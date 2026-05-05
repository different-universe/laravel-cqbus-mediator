<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\Basic;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\QueryHandler;

#[QueryHandler]
final class BasicQueryHandler
{
    public function handle(BasicQuery $query): array
    {
        return [
            'query' => $query::class,
            'is_success' => true,
        ];
    }
}
