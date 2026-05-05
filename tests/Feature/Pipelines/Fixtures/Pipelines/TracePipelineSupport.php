<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines;

use Closure;

final class TracePipelineSupport
{
    public static function wrap(mixed $payload, Closure $next, string $label): mixed
    {
        if (\is_object($payload) && isset($payload->trace) && \is_array($payload->trace)) {
            /** @var object{trace: list<string>} $payload */
            $payload->trace[] = 'before:' . $label;
        } else {
            $payload = self::ensureTrace($payload);
            $payload['trace'][] = 'before:' . $label;
        }

        $result = $next($payload);
        $result = self::ensureTrace($result);
        $result['trace'][] = 'after:' . $label;

        return $result;
    }

    /**
     * @return array{trace: list<string>}
     */
    private static function ensureTrace(mixed $payload): array
    {
        if (\is_array($payload) && isset($payload['trace']) && \is_array($payload['trace'])) {
            /** @var array{trace: list<string>} $payload */
            return $payload;
        }

        return ['trace' => []];
    }
}
