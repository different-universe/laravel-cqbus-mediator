<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Validation;

final class ValidConcreteHandler
{
    public function handle(ValidPayload $payload): ValidPayload
    {
        return $payload;
    }
}
