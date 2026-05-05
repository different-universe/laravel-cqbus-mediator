<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithInternalHandler;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\InternalHandler;

#[InternalHandler('single.internal')]
final class SingleInternalHandler
{
    public function handle(WithInternalHandlerCommand $command): WithInternalHandlerCommand
    {
        $command->internalHandler = self::class;

        return $command;
    }
}
