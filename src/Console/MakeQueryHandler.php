<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Console;

use Override;

class MakeQueryHandler extends MediatorGeneratorCommand
{
    /**
     * @var string
     */
    protected $name = 'make:mediator:query-handler';

    /**
     * @var string
     */
    protected $description = 'Create a new mediator query handler class.';

    /**
     * @var string
     */
    protected $type = 'query handler';

    #[Override]
    protected function getStub(): string
    {
        return $this->resolveStub('query-handler');
    }
}
