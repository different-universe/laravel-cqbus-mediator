<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\Invalid\IntersectionType;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler]
final class IntersectionTypeHandler
{
    public function handle(RequiresId&TracksVersion $payload): string
    {
        return 'invalid';
    }
}
