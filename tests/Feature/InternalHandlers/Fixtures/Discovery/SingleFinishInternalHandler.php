<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\InternalHandlers\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\InternalHandler;

#[InternalHandler('single.finish')]
final class SingleFinishInternalHandler
{
    /**
     * @param array{trace: list<string>} $payload
     * @return array{trace: list<string>}
     */
    public function handle(array $payload): array
    {
        $payload['trace'][] = 'internal:single-finish';

        return $payload;
    }
}
