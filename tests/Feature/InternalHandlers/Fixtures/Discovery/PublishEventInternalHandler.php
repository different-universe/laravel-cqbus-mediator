<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\InternalHandlers\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\InternalHandler;

#[InternalHandler('publish.event')]
final class PublishEventInternalHandler
{
    /**
     * @param array{trace: list<string>, invoice?: string} $payload
     * @return array{trace: list<string>, invoice?: string}
     */
    public function handle(array $payload): array
    {
        $payload['trace'][] = 'internal:publish-event';

        return $payload;
    }
}
