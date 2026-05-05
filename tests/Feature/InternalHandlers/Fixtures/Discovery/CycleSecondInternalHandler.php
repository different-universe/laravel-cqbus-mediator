<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\InternalHandlers\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\InternalHandler;

#[InternalHandler('cycle.second', 'cycle.first')]
final class CycleSecondInternalHandler
{
    /**
     * @param array{trace: list<string>} $payload
     * @return array{trace: list<string>}
     */
    public function handle(array $payload): array
    {
        $payload['trace'][] = 'internal:cycle-second';

        return $payload;
    }
}
