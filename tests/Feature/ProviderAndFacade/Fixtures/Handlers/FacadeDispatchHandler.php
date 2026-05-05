<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\ProviderAndFacade\Fixtures\Handlers;

use DifferentUniverse\CqbusMediator\Tests\Feature\ProviderAndFacade\Fixtures\Messages\FacadeDispatchMessage;

final class FacadeDispatchHandler
{
    public function handle(mixed $payload): mixed
    {
        if ($payload instanceof FacadeDispatchMessage) {
            return 'facade:' . $payload->number;
        }

        return [
            'facade' => $payload,
        ];
    }
}
