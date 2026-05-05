<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Attributes\Handlers;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
final readonly class InternalHandler extends AbstractHandler
{
    public function __construct(string $inputChannel, string $outputChannel = '')
    {
        parent::__construct($inputChannel, $outputChannel);
    }
}
