<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Contracts;

interface Mediator
{
    public function send(object $message): mixed;

    public function sendToChannel(string $inputChannel, mixed $payload = null): mixed;
}
