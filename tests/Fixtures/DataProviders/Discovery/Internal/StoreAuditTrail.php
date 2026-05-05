<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\DataProviders\Discovery\Internal;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\InternalHandler;

#[InternalHandler('audit.store', 'audit.publish')]
final class StoreAuditTrail
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
