<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\Noise;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\QueryHandler;

#[QueryHandler]
final class NoiseFourHandler
{
    public function handle(NoiseFourQuery $query): string
    {
        return $query::class;
    }
}
