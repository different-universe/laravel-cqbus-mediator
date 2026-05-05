<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\Noise;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler('noise.three')]
final class NoiseThreeHandler
{
    public function handle(): bool
    {
        return \random_int(0, 1) === 1;
    }
}
