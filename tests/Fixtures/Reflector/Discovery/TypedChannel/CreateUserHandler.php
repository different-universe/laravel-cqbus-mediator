<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\TypedChannel;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler]
final class CreateUserHandler
{
    public function handle(CreateUser $command): string
    {
        return 'created';
    }
}
