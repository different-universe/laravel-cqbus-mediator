<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Attributes\Pipelines;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
final readonly class WithoutGlobalPipeline extends AbstractPipeline
{
}
