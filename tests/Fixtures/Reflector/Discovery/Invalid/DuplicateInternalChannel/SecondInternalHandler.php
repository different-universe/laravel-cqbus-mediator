<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\Invalid\DuplicateInternalChannel;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\InternalHandler;

#[InternalHandler('audit.shared')]
final class SecondInternalHandler
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
