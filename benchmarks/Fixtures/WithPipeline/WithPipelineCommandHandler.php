<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithPipeline;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;

#[CommandHandler]
#[Pipeline(LocalPipeline::class)]
final class WithPipelineCommandHandler
{
    public function Handle(WithPipelineCommand $command): WithPipelineCommand
    {
        $command->ready = true;

        return $command;
    }
}
