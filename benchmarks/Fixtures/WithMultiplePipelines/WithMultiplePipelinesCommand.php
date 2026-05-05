<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithMultiplePipelines;

final class WithMultiplePipelinesCommand
{
    public bool $ready = false;

    public array $pipes = [];
}
