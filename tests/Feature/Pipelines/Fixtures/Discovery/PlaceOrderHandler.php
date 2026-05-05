<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Messages\PlaceOrder;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines\LocalFirstTracePipeline;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines\LocalSecondTracePipeline;

#[CommandHandler]
#[Pipeline(LocalFirstTracePipeline::class)]
#[Pipeline(LocalSecondTracePipeline::class)]
final class PlaceOrderHandler
{
    /**
     * @return array{trace: list<string>}
     */
    public function handle(PlaceOrder $command): array
    {
        return [
            'trace' => [...$command->trace, 'handler:place-order'],
        ];
    }
}
