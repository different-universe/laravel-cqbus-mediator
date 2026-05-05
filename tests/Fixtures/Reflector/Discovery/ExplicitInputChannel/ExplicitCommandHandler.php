<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\ExplicitInputChannel;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler('users.create', 'audit.store')]
final class ExplicitCommandHandler
{
    public function handle(GenericPayload $payload): string
    {
        return 'ok';
    }
}
