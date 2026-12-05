<?php

namespace App\Support\PrototypeData;

/**
 * Single switch between visual-only fixtures and real application data.
 *
 * During feature wiring (implementation-plan Section 24) change USE_FIXTURES
 * to false and replace each provider with the approved controller/query path.
 * Components and Blade views do not change.
 */
final class DataSource
{
    private const USE_FIXTURES = true;

    private const FIXTURE_PATH = __DIR__ . '/../../../frontend/src/fixtures/';

    public static function courses(): array
    {
        return self::USE_FIXTURES ? self::fixture('courses') : [];
    }

    public static function students(): array
    {
        return self::USE_FIXTURES ? self::fixture('students') : [];
    }

    public static function messages(): array
    {
        return self::USE_FIXTURES ? self::fixture('messages') : [];
    }

    /**
     * Computed values are intentionally neutral until the approved rule exists.
     * Callers must render this as unavailable and log an OPEN QUESTION.
     */
    public static function computedValue(string $key): null
    {
        return null;
    }

    private static function fixture(string $name): array
    {
        $path = self::FIXTURE_PATH . $name . '.php';

        return is_file($path) ? (require $path) : [];
    }
}
