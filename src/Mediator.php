<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator;

use Closure;
use DifferentUniverse\CqbusMediator\Contracts\ContainerResolver;
use DifferentUniverse\CqbusMediator\Contracts\Mediator as MediatorInterface;
use DifferentUniverse\CqbusMediator\Data\Handler;
use DifferentUniverse\CqbusMediator\DataProviders\DataProvider;
use Illuminate\Contracts\Container\Container;
use Illuminate\Pipeline\Pipeline;
use RuntimeException;

readonly class Mediator implements MediatorInterface
{
    public function __construct(
        protected ContainerResolver $containerResolver,
        protected DataProvider $dataProvider,
    ) {
    }

    /**
     * @throws RuntimeException
     */
    public function send(object $message): mixed
    {
        return $this->sendToChannel($message::class, $message);
    }

    /**
     * @throws RuntimeException
     */
    public function sendToChannel(string $inputChannel, mixed $payload = null): mixed
    {
        $handlerData = $this->dataProvider->getHandler($inputChannel);
        $container = $this->containerResolver->getInstance();
        $handler = $this->makeHandler($container, $handlerData);

        if ($handlerData->pipelines === []) {
            return $handler($payload);
        }

        return (new Pipeline($container))
            ->send($payload)
            ->through($handlerData->pipelines)
            ->then($handler);
    }

    /**
     * @return Closure(mixed): (mixed)
     */
    protected function makeHandler(Container $container, Handler $handlerData): Closure
    {
        return function (mixed $payload) use ($container, $handlerData): mixed {
            $result = $container->make($handlerData->class)->handle($payload);
            $outputChannel = $handlerData->outputChannel;

            if ($outputChannel === '') {
                return $result;
            }

            $visitedChannels = [$outputChannel => true];

            do {
                $handlerData = $this->dataProvider->getInternalHandler($outputChannel);
                $result = $container->make($handlerData->class)->handle($result);
                $outputChannel = $handlerData->outputChannel;

                if ($outputChannel === '') {
                    break;
                }

                if (isset($visitedChannels[$outputChannel])) {
                    throw new RuntimeException("Circular output channel detected: {$outputChannel}.");
                }

                $visitedChannels[$outputChannel] = true;
            } while (true);

            return $result;
        };
    }
}
