<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithInternalHandler;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler(outputChannel: 'single.internal')]
final class WithInternalHandlerCommandHandler
{
    public function Handle(WithInternalHandlerCommand $command): WithInternalHandlerCommand
    {
        $command->ready = true;

        return $command;
    }
}
