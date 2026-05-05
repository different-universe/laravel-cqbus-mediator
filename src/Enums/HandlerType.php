<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Enums;

enum HandlerType
{
    case CommandHandler;
    case QueryHandler;
    case InternalHandler;
}
