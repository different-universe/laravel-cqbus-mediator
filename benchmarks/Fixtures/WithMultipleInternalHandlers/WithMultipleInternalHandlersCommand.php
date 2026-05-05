<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithMultipleInternalHandlers;

final class WithMultipleInternalHandlersCommand
{
    public bool $ready = false;

    public array $internalHandlers = [];
}
