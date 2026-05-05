<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\Invalid\MissingClassType;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler]
final class MissingClassTypeHandler
{
    public function handle(MissingPayload $payload): string
    {
        return 'invalid';
    }
}
