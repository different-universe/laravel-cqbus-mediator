<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Console\Fixtures\InvalidPipeline\Handlers;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;
use DifferentUniverse\CqbusMediator\Tests\Feature\Console\Fixtures\InvalidPipeline\Pipelines\MissingHandlePipeline;

#[CommandHandler('orders.invalid-pipeline')]
#[Pipeline(MissingHandlePipeline::class)]
final class InvalidPipelineOrderHandler
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
