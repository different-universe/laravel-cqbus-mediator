<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Console;

use Override;

class MakeCommandHandler extends MediatorGeneratorCommand
{
    /**
     * @var string
     */
    protected $name = 'make:mediator:command-handler';

    /**
     * @var string
     */
    protected $description = 'Create a new mediator command handler class.';

    /**
     * @var string
     */
    protected $type = 'command handler';

    #[Override]
    protected function getStub(): string
    {
        return $this->resolveStub('command-handler');
    }
}
