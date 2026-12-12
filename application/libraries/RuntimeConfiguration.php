<?php

declare(strict_types=1);

/**
 * Validates environment settings before the framework loads application code.
 */
final class RuntimeConfiguration
{
    /**
     * @param array<string, string|null> $environment
     * @return array<string, string>
     */
    public static function fromEnvironment(?array $environment = null): array
    {
        $values = $environment ?? self::readEnvironment();
        $runtime = $values['CI_ENV'] ?? 'development';

        if (!in_array($runtime, array('development', 'testing', 'production'), true)) {
            throw new InvalidArgumentException('The CI_ENV value is not supported.');
        }

        if ($runtime === 'production') {
            self::requireProductionValue($values, 'APP_BASE_URL');
            self::requireProductionValue($values, 'APP_ENCRYPTION_KEY');
            self::requireProductionValue($values, 'DB_HOST');
            self::requireProductionValue($values, 'DB_USERNAME');
            self::requireProductionValue($values, 'DB_PASSWORD');
            self::requireProductionValue($values, 'DB_DATABASE');
        }

        return array(
            'CI_ENV' => $runtime,
            'APP_BASE_URL' => self::value($values, 'APP_BASE_URL', 'http://localhost:8080/'),
            'APP_ENCRYPTION_KEY' => self::value($values, 'APP_ENCRYPTION_KEY', ''),
            'DB_HOST' => self::value($values, 'DB_HOST', 'db'),
            'DB_USERNAME' => self::value($values, 'DB_USERNAME', 'thoth'),
            'DB_PASSWORD' => self::value($values, 'DB_PASSWORD', 'thoth'),
            'DB_DATABASE' => self::value($values, 'DB_DATABASE', 'thoth'),
        );
    }

    /**
     * @param array<string, string|null> $environment
     */
    private static function requireProductionValue(array $environment, string $name): void
    {
        $value = $environment[$name] ?? null;

        if (
            $value === null
            || trim($value) === ''
            || in_array($value, array('thoth', 'root', 'change-me', 'local-development-key'), true)
        ) {
            throw new InvalidArgumentException($name . ' must be configured for production.');
        }
    }

    /**
     * @param array<string, string|null> $environment
     */
    private static function value(array $environment, string $name, string $default): string
    {
        $value = $environment[$name] ?? null;

        return $value === null || $value === '' ? $default : $value;
    }

    /**
     * @return array<string, string|null>
     */
    private static function readEnvironment(): array
    {
        $names = array(
            'CI_ENV',
            'APP_BASE_URL',
            'APP_ENCRYPTION_KEY',
            'DB_HOST',
            'DB_USERNAME',
            'DB_PASSWORD',
            'DB_DATABASE',
        );
        $values = array();

        foreach ($names as $name) {
            $value = $_SERVER[$name] ?? getenv($name);
            $values[$name] = $value === false ? null : $value;
        }

        return $values;
    }
}
