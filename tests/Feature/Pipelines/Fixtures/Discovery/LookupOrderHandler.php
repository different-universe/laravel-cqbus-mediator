<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\QueryHandler;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Messages\LookupOrder;

#[QueryHandler]
final class LookupOrderHandler
{
    /**
     * @return array{trace: list<string>}
     */
    public function handle(LookupOrder $query): array
    {
        return [
            'trace' => [...$query->trace, 'handler:lookup-order'],
        ];
    }
}
