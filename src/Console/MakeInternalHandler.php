<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Console;

use Override;

class MakeInternalHandler extends MediatorGeneratorCommand
{
    /**
     * @var string
     */
    protected $name = 'make:mediator:internal-handler';

    /**
     * @var string
     */
    protected $description = 'Create a new mediator internal handler class.';

    /**
     * @var string
     */
    protected $type = 'internal handler';

    #[Override]
    protected function getStub(): string
    {
        return $this->resolveStub('internal-handler');
    }
}
