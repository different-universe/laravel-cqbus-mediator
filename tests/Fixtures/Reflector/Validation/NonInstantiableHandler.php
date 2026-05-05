<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Validation;

abstract class NonInstantiableHandler
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
