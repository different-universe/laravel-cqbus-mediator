<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\ExplicitInputChannel;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\QueryHandler;

#[QueryHandler('users.lookup')]
final class ExplicitQueryHandler
{
    public function handle(GenericPayload $payload): array
    {
        return [];
    }
}
