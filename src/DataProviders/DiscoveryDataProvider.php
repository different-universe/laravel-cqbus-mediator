<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\DataProviders;

use DifferentUniverse\CqbusMediator\Data\Handler;
use DifferentUniverse\CqbusMediator\Enums\HandlerType;
use DifferentUniverse\CqbusMediator\Exceptions\HandlerNotFoundException;
use DifferentUniverse\CqbusMediator\Support\Reflector;

class DiscoveryDataProvider extends DataProvider
{
    /**
     * @param class-string|string $inputChannel
     * @throws HandlerNotFoundException
     */
    public function getHandler(string $inputChannel): Handler
    {
        $handlerClass = $this->getHandlerClass($inputChannel);

        /** @var array{type: HandlerType, output_channel: string, pipelines?: list<class-string|string>} $handlerData */
        $handlerData = $this->handlers[$handlerClass];

        $outputChannel = $handlerData['output_channel'];
        $pipelines = $handlerData['pipelines'] ?? null;

        if ($pipelines === null) {
            $this->handlers[$handlerClass]['pipelines'] = $pipelines = Reflector::getPipelines($handlerClass, $handlerData['type']);
        }

        return new Handler($handlerClass, $pipelines, $outputChannel);
    }
}
