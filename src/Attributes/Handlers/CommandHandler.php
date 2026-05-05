<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Attributes\Handlers;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
final readonly class CommandHandler extends AbstractHandler
{
}
