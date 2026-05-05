<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Concerns;

use Closure;
use Throwable;

trait AssertsExceptionMessages
{
    /**
     * @param class-string<Throwable> $exceptionClass
     * @param list<string> $expectedMessageParts
     */
    protected function assertExceptionMessageContainsParts(
        string $exceptionClass,
        Closure $callback,
        array $expectedMessageParts,
    ): Throwable {
        try {
            $callback();

            self::fail("Expected {$exceptionClass} was not thrown.");
        } catch (Throwable $exception) {
            self::assertInstanceOf($exceptionClass, $exception);

            foreach ($expectedMessageParts as $messagePart) {
                self::assertStringContainsString($messagePart, $exception->getMessage());
            }

            return $exception;
        }
    }
}
