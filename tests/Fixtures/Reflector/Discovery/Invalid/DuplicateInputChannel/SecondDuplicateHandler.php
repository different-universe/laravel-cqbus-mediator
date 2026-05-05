<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\Invalid\DuplicateInputChannel;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\QueryHandler;

#[QueryHandler('shared.key')]
final class SecondDuplicateHandler
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
