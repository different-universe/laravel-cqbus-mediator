<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithInternalHandler;

final class WithInternalHandlerCommand
{
    public bool $ready = false;

    public ?string $internalHandler = null;
}
