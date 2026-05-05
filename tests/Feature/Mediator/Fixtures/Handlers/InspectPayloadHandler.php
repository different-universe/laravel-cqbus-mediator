<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Handlers;

final class InspectPayloadHandler
{
    public function handle(mixed $payload): array
    {
        return [
            'payload' => $payload,
        ];
    }
}
