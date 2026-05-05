<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\Invalid\NullableParameter;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler]
final class NullableParameterHandler
{
    public function handle(?NullableParameterPayload $payload): string
    {
        return 'invalid';
    }
}
