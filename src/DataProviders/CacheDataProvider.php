<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\DataProviders;

use DifferentUniverse\CqbusMediator\Data\Handler;
use DifferentUniverse\CqbusMediator\Exceptions\HandlerNotFoundException;

class CacheDataProvider extends DataProvider
{
    /**
     * @param class-string|string $inputChannel
     * @throws HandlerNotFoundException
     */
    public function getHandler(string $inputChannel): Handler
    {
        $handlerClass = $this->getHandlerClass($inputChannel);

        /** @var array{pipelines: list<class-string|string>, output_channel: string} $handlerData */
        $handlerData = $this->handlers[$handlerClass];

        return new Handler($handlerClass, $handlerData['pipelines'], $handlerData['output_channel']);
    }
}
