<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\DataProviders\Discovery\Internal;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\InternalHandler;

#[InternalHandler('audit.publish')]
final class PublishAuditTrail
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
