<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Handlers;

final class NullPayloadHandler
{
    public function handle(mixed $payload): string
    {
        return $payload === null ? 'null-payload' : 'unexpected-payload';
    }
}
