<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\WithoutGlobalPipeline;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines\GlobalTracePipeline;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines\WithoutOneLocalPipeline;

#[CommandHandler('orders.without-one')]
#[WithoutGlobalPipeline(GlobalTracePipeline::class)]
#[Pipeline(WithoutOneLocalPipeline::class)]
final class WithoutOneGlobalHandler
{
    /**
     * @param array{trace: list<string>} $payload
     * @return array{trace: list<string>}
     */
    public function handle(array $payload): array
    {
        $payload['trace'][] = 'handler:without-one';

        return $payload;
    }
}
