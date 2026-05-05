<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\Invalid\TooManyParameters;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler]
final class TooManyParametersHandler
{
    public function handle(FirstPayload $first, SecondPayload $second): string
    {
        return 'invalid';
    }
}
