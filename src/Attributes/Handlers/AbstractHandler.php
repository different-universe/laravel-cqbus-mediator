<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Attributes\Handlers;

abstract readonly class AbstractHandler
{
    public string $inputChannel;

    public string $outputChannel;

    public function __construct(string $inputChannel = '', string $outputChannel = '')
    {
        $this->inputChannel = \trim($inputChannel);
        $this->outputChannel = \trim($outputChannel);
    }
}
