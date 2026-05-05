<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\DataProviders;

use DifferentUniverse\CqbusMediator\Data\Handler;
use DifferentUniverse\CqbusMediator\Data\InternalHandler;
use DifferentUniverse\CqbusMediator\Exceptions\HandlerNotFoundException;

abstract class DataProvider
{
    public function __construct(
        protected array $channelHandlerMap,
        protected array $handlers,
        protected array $internalHandlers,
    ) {
    }

    /**
     * @throws HandlerNotFoundException
     */
    public function getInternalHandler(string $inputChannel): InternalHandler
    {
        /** @var array{class: class-string, output_channel: string}|null $handlerData */
        $handlerData = $this->internalHandlers[$inputChannel] ?? null;

        if ($handlerData === null) {
            throw new HandlerNotFoundException("Internal handler for channel {$inputChannel} was not found.");
        }

        return new InternalHandler($handlerData['class'], $handlerData['output_channel']);
    }

    /**
     * @param class-string|string $inputChannel
     */
    abstract public function getHandler(string $inputChannel): Handler;

    /**
     * @param class-string|string $inputChannel
     * @return class-string
     * @throws HandlerNotFoundException
     */
    protected function getHandlerClass(string $inputChannel): string
    {
        $handlerClass = $this->channelHandlerMap[$inputChannel] ?? null;

        if ($handlerClass === null) {
            throw new HandlerNotFoundException("Handler for input channel or message class {$inputChannel} was not found.");
        }

        return $handlerClass;
    }
}
