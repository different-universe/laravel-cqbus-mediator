<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Pipelines;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\QueryHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\WithoutAllGlobalPipelines;

#[QueryHandler('pipelines.without-all')]
#[WithoutAllGlobalPipelines]
#[Pipeline(RemoveCommandPipeline::class . ':local')]
final class WithoutAllGlobalsHandler
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
