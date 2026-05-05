<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Facades;

use DifferentUniverse\CqbusMediator\Contracts\Mediator as MediatorInterface;
use Illuminate\Support\Facades\Facade;

/**
 * @method static mixed send(object $message)
 * @method static mixed sendToChannel(string $inputChannel, mixed $payload = null)
 *
 * @see \DifferentUniverse\CqbusMediator\Contracts\Mediator
 */
class Mediator extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return MediatorInterface::class;
    }
}
