<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\Noise;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler]
final class NoiseEightHandler
{
    public function handle(NoiseUnionFirstCommand|NoiseUnionSecondCommand $command): string
    {
        return $command::class;
    }
}
