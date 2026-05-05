<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines\ParameterizedTracePipeline;

#[CommandHandler('orders.parameterized')]
#[Pipeline(ParameterizedTracePipeline::class . ':slack')]
final class ParameterizedPipelineHandler
{
    /**
     * @param array{trace: list<string>} $payload
     * @return array{trace: list<string>}
     */
    public function handle(array $payload): array
    {
        $payload['trace'][] = 'handler:parameterized';

        return $payload;
    }
}
