<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\QueryHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\WithoutAllGlobalPipelines;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines\LocalOnlyTracePipeline;

#[QueryHandler('orders.without-all')]
#[WithoutAllGlobalPipelines]
#[Pipeline(LocalOnlyTracePipeline::class)]
final class WithoutAllGlobalsHandler
{
    /**
     * @param array{trace: list<string>} $payload
     * @return array{trace: list<string>}
     */
    public function handle(array $payload): array
    {
        $payload['trace'][] = 'handler:without-all';

        return $payload;
    }
}
