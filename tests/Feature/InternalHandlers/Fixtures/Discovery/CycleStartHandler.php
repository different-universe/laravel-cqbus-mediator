<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\InternalHandlers\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler('internal.cycle', 'cycle.first')]
final class CycleStartHandler
{
    /**
     * @param array{trace: list<string>} $payload
     * @return array{trace: list<string>}
     */
    public function handle(array $payload): array
    {
        $payload['trace'][] = 'handler:cycle-start';

        return $payload;
    }
}
