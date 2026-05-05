<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Validation;

final class PrivateHandleHandler
{
    private function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
