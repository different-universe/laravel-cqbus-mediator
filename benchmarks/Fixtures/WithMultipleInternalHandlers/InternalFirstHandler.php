<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithMultipleInternalHandlers;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\InternalHandler;

#[InternalHandler('multiple.first.internal', 'multiple.second.internal')]
final class InternalFirstHandler
{
    public function handle(WithMultipleInternalHandlersCommand $command): WithMultipleInternalHandlersCommand
    {
        $command->internalHandlers[] = self::class;

        return $command;
    }
}
