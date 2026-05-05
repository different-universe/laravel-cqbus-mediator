<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\InternalHandlers\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\InternalHandler;

#[InternalHandler('audit.log', 'publish.event')]
final class AuditLogInternalHandler
{
    /**
     * @param array{trace: list<string>, invoice?: string} $payload
     * @return array{trace: list<string>, invoice?: string}
     */
    public function handle(array $payload): array
    {
        $payload['trace'][] = 'internal:audit-log';

        return $payload;
    }
}
