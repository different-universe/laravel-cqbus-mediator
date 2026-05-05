<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\Noise;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\QueryHandler;

#[QueryHandler]
final class NoiseSevenHandler
{
    public function handle(NoiseSevenQuery $query): string
    {
        return $query::class;
    }
}
