<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Pipelines;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;

#[CommandHandler('pipelines.global')]
#[Pipeline(RemoveCommandPipeline::class . ':command')]
final class GlobalPipelineHandler
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
