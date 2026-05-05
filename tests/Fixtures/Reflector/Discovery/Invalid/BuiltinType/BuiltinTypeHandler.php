<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\Invalid\BuiltinType;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler]
final class BuiltinTypeHandler
{
    public function handle(string $payload): string
    {
        return $payload;
    }
}
