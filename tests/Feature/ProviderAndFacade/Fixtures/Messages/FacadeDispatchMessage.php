<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\ProviderAndFacade\Fixtures\Messages;

final readonly class FacadeDispatchMessage
{
    public function __construct(
        public string $number,
    ) {
    }
}
