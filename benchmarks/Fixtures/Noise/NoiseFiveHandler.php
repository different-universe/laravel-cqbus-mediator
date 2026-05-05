<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\Noise;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\QueryHandler;

#[QueryHandler]
final class NoiseFiveHandler
{
    public function handle(NoiseFiveQuery $query): string
    {
        return $query::class;
    }
}
