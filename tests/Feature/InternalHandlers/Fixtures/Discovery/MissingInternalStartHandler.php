<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\InternalHandlers\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler('internal.missing', 'missing.internal')]
final class MissingInternalStartHandler
{
    public function handle(array $payload): array
    {
        $payload['trace'][] = 'handler:missing-start';

        return $payload;
    }
}
