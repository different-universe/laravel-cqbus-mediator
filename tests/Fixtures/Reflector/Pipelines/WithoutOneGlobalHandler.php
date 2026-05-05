<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Pipelines;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\WithoutGlobalPipeline;

#[CommandHandler('pipelines.without-one')]
#[WithoutGlobalPipeline(AppendAuditPipeline::class)]
#[Pipeline(RemoveCommandPipeline::class)]
final class WithoutOneGlobalHandler
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
