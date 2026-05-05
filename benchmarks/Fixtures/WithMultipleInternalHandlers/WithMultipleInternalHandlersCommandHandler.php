<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithMultipleInternalHandlers;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler(outputChannel: 'multiple.first.internal')]
final class WithMultipleInternalHandlersCommandHandler
{
    public function Handle(WithMultipleInternalHandlersCommand $command): WithMultipleInternalHandlersCommand
    {
        $command->ready = true;

        return $command;
    }
}
