<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\Invalid\MultipleAttributes;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Handlers\QueryHandler;

#[CommandHandler]
#[QueryHandler]
final class MultipleAttributesHandler
{
    public function handle(MultipleAttributesPayload $payload): mixed
    {
        return $payload;
    }
}
