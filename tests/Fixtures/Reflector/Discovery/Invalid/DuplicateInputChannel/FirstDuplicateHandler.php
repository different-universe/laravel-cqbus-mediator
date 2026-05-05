<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\Invalid\DuplicateInputChannel;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler('shared.key')]
final class FirstDuplicateHandler
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
