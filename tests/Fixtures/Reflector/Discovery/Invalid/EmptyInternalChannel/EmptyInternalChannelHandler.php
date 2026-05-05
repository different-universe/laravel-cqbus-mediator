<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\Invalid\EmptyInternalChannel;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\InternalHandler;

#[InternalHandler('')]
final class EmptyInternalChannelHandler
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
