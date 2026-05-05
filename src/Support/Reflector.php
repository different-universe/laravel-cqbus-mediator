<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Support;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\AbstractHandler;
use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Handlers\InternalHandler;
use DifferentUniverse\CqbusMediator\Attributes\Handlers\QueryHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\AbstractPipeline;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\WithoutAllGlobalPipelines;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\WithoutGlobalPipeline;
use DifferentUniverse\CqbusMediator\Enums\HandlerType;
use DifferentUniverse\CqbusMediator\Exceptions\InvalidHandlerException;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionException;
use ReflectionIntersectionType;
use ReflectionNamedType;
use ReflectionParameter;
use ReflectionType;
use Spatie\StructureDiscoverer\Discover;

class Reflector
{
    /**
     * @param list<string> $discoveryPaths
     * @return array{
     * channel_handler_map: array<class-string|string, class-string>,
     * handlers: array<class-string, array{type: HandlerType, output_channel: string}>,
     * internal_handlers: array<string, array{class: class-string, output_channel: string}>,
     * }
     * @throws InvalidHandlerException
     */
    public static function discoverMediatorClasses(array $discoveryPaths): array
    {
        $discoveredClasses = Discover::in(...$discoveryPaths)
            ->classes()
            ->withAttribute(CommandHandler::class, QueryHandler::class, InternalHandler::class)
            ->get();

        $data = [
            'channel_handler_map' => [],
            'handlers' => [],
            'internal_handlers' => [],
        ];

        foreach ($discoveredClasses as $discoveredClass) {
            $handlerClass = \is_string($discoveredClass) ? $discoveredClass : $discoveredClass->getFcqn();
            $reflectionClass = new ReflectionClass($handlerClass);

            static::validateHandler($reflectionClass);

            $attribute = static::getHandlerAttribute($reflectionClass);

            $type = match (true) {
                $attribute instanceof CommandHandler => HandlerType::CommandHandler,
                $attribute instanceof QueryHandler => HandlerType::QueryHandler,
                $attribute instanceof InternalHandler => HandlerType::InternalHandler,
            };

            if ($type === HandlerType::InternalHandler) {
                $inputChannel = $attribute->inputChannel;

                if ($inputChannel === '') {
                    throw new InvalidHandlerException("The internal handler {$handlerClass} must specify an input channel and the channel value must not be the empty string.");
                }

                if (isset($data['internal_handlers'][$inputChannel])) {
                    $registeredHandler = $data['internal_handlers'][$inputChannel]['class'];
                    throw new InvalidHandlerException("Duplicate internal handler input channel '{$inputChannel}' detected for classes {$registeredHandler} and {$handlerClass}.");
                }

                $data['internal_handlers'][$inputChannel] = [
                    'class' => $handlerClass,
                    'output_channel' => $attribute->outputChannel,
                ];
            } else {
                $inputChannels = static::getHandlerInputChannels($attribute, $reflectionClass);

                foreach ($inputChannels as $inputChannel) {
                    if (isset($data['channel_handler_map'][$inputChannel])) {
                        $registeredHandler = $data['channel_handler_map'][$inputChannel];
                        throw new InvalidHandlerException("Duplicate input channel or message class '{$inputChannel}' detected for classes {$registeredHandler} and {$handlerClass}.");
                    }

                    $data['channel_handler_map'][$inputChannel] = $handlerClass;
                }

                $data['handlers'][$handlerClass] = [
                    'type' => $type,
                    'output_channel' => $attribute->outputChannel,
                ];
            }
        }

        return $data;
    }

    /**
     * @param ReflectionClass|class-string $class
     * @throws InvalidHandlerException
     * @throws ReflectionException
     */
    public static function validateHandler(ReflectionClass|string $class): void
    {
        if (\is_string($class)) {
            $class = new ReflectionClass($class);
        }

        if (!$class->isInstantiable()) {
            throw new InvalidHandlerException("The {$class->name} class must be instantiable.");
        }

        if (!$class->hasMethod('handle')) {
            throw new InvalidHandlerException("The {$class->name} class must have a handle method.");
        }

        $method = $class->getMethod('handle');

        if (!$method->isPublic()) {
            throw new InvalidHandlerException("The {$class->name}::handle() method must be public.");
        }

        if ($method->isStatic()) {
            throw new InvalidHandlerException("The {$class->name}::handle() must not be static.");
        }
    }

    /**
     * @throws InvalidHandlerException
     */
    protected static function getHandlerAttribute(ReflectionClass $class): AbstractHandler
    {
        $attributes = $class->getAttributes(AbstractHandler::class, ReflectionAttribute::IS_INSTANCEOF);

        if (\count($attributes) > 1) {
            throw new InvalidHandlerException("The {$class->name} class cannot have multiple handler attributes.");
        }

        return $attributes[0]->newInstance();
    }

    /**
     * @return list<class-string|string>
     * @throws InvalidHandlerException
     */
    protected static function getHandlerInputChannels(CommandHandler|QueryHandler $attribute, ReflectionClass $class): array
    {
        $parameters = $class->getMethod('handle')->getParameters();
        $numberOfParameters = \count($parameters);

        if ($numberOfParameters > 1) {
            throw new InvalidHandlerException("The {$class->name}::handle() method must not have more than one parameter.");
        }

        $inputChannel = $attribute->inputChannel;

        if ($inputChannel !== '') {
            return [$inputChannel];
        }

        if ($numberOfParameters === 0) {
            throw new InvalidHandlerException("The {$class->name}::handle() method must have a typed parameter, or specify the input channel via the attribute.");
        }

        $parameter = $parameters[0];

        if ($parameter->allowsNull()) {
            throw new InvalidHandlerException("The \${$parameter->getName()} parameter of the {$class->name}::handle() method cannot be nullable, if the input channel is not specified via the attribute.");
        }

        $parameterType = $parameter->getType();

        if ($parameterType === null) {
            throw new InvalidHandlerException("The \${$parameter->getName()} parameter of the {$class->name}::handle() method must be typed, or specify input channel via the attribute.");
        }

        if ($parameterType instanceof ReflectionIntersectionType) {
            throw new InvalidHandlerException("Intersection types for the \${$parameter->getName()} parameter of the {$class->name}::handle() method is not supported, if the input channel is not specified via the attribute.");
        }

        if ($parameterType instanceof ReflectionNamedType) {
            return [static::getHandlerInputChannelFromType($parameterType, $parameter, $class)];
        }

        return \array_map(function (ReflectionType $type) use ($parameter, $class): string {
            if ($type instanceof ReflectionIntersectionType) {
                throw new InvalidHandlerException("Intersection types for the \${$parameter->getName()} parameter of the {$class->name}::handle() method is not supported, if the input channel is not specified via the attribute.");
            }

            /** @var ReflectionNamedType $type */
            return static::getHandlerInputChannelFromType($type, $parameter, $class);
        }, $parameterType->getTypes());
    }

    /**
     * @return class-string
     * @throws InvalidHandlerException
     */
    protected static function getHandlerInputChannelFromType(ReflectionNamedType $type, ReflectionParameter $parameter, ReflectionClass $class): string
    {
        if ($type->isBuiltin()) {
            throw new InvalidHandlerException("The \${$parameter->getName()} parameter of the {$class->name}::handle() method can only be typed using a class, if the input channel is not specified via the attribute.");
        }

        $inputChannel = $type->getName();

        if (!\class_exists($inputChannel)) {
            throw new InvalidHandlerException("The \${$parameter->getName()} parameter of the {$class->name}::handle() method has type {$inputChannel}, but no class with that name was found.");
        }

        return $inputChannel;
    }

    /**
     * @param class-string $handler
     * @return list<class-string|string>
     */
    public static function getPipelines(string $handler, HandlerType $type): array
    {
        $class = new ReflectionClass($handler);

        $pipelines = static::getPipelinesList($class->getAttributes(Pipeline::class));

        if ($class->getAttributes(WithoutAllGlobalPipelines::class) !== []) {
            return $pipelines;
        }

        $globalPipelines = match ($type) {
            HandlerType::CommandHandler => MediatorConfig::getCommandPipelines(),
            HandlerType::QueryHandler => MediatorConfig::getQueryPipelines(),
        };

        if ($globalPipelines === []) {
            return $pipelines;
        }

        $withoutPipelines = static::getPipelinesList($class->getAttributes(WithoutGlobalPipeline::class));

        if ($withoutPipelines !== []) {
            $globalPipelines = \array_diff($globalPipelines, $withoutPipelines);
        }

        return \array_merge($globalPipelines, $pipelines);
    }

    /**
     * @param list<ReflectionAttribute<AbstractPipeline>> $attributes
     * @return list<class-string|string>
     */
    protected static function getPipelinesList(array $attributes): array
    {
        if ($attributes === []) {
            return [];
        }

        $pipelines = [];

        foreach ($attributes as $attribute) {
            foreach ($attribute->newInstance()->pipes as $pipe) {
                $pipelines[] = $pipe;
            }
        }

        return $pipelines;
    }
}
