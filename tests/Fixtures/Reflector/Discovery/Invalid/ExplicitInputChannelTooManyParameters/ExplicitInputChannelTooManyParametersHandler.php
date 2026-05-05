<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\Invalid\ExplicitInputChannelTooManyParameters;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler('users.create')]
final class ExplicitInputChannelTooManyParametersHandler
{
    public function handle(FirstPayload $first, SecondPayload $second): string
    {
        return 'invalid';
    }
}
