<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithMultiplePipelines;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;

#[CommandHandler]
#[Pipeline(LocalFirstPipeline::class)]
#[Pipeline(LocalSecondPipeline::class)]
#[Pipeline(LocalThirdPipeline::class)]
final class WithMultiplePipelinesCommandHandler
{
    public function Handle(WithMultiplePipelinesCommand $command): WithMultiplePipelinesCommand
    {
        $command->ready = true;

        return $command;
    }
}
