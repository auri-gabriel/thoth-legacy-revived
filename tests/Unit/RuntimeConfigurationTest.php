<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class RuntimeConfigurationTest extends TestCase
{
    public function testProductionRejectsMissingEncryptionKey(): void
    {
        $this->expectException(InvalidArgumentException::class);

        RuntimeConfiguration::fromEnvironment(array(
            'CI_ENV' => 'production',
            'APP_BASE_URL' => 'https://thoth.example',
            'DB_HOST' => 'database.example',
            'DB_USERNAME' => 'thoth-production',
            'DB_PASSWORD' => 'production-database-password',
            'DB_DATABASE' => 'thoth-production',
        ));
    }

    public function testProductionRejectsDevelopmentDatabasePassword(): void
    {
        $this->expectException(InvalidArgumentException::class);

        RuntimeConfiguration::fromEnvironment(array(
            'CI_ENV' => 'production',
            'APP_BASE_URL' => 'https://thoth.example',
            'APP_ENCRYPTION_KEY' => 'production-encryption-key',
            'DB_HOST' => 'database.example',
            'DB_USERNAME' => 'thoth-production',
            'DB_PASSWORD' => 'thoth',
            'DB_DATABASE' => 'thoth-production',
        ));
    }

    public function testDevelopmentUsesExplicitLocalDefaults(): void
    {
        $configuration = RuntimeConfiguration::fromEnvironment(array(
            'CI_ENV' => 'development',
        ));

        self::assertSame('development', $configuration['CI_ENV']);
        self::assertSame('db', $configuration['DB_HOST']);
        self::assertSame('thoth', $configuration['DB_PASSWORD']);
    }

    public function testProductionAcceptsExplicitSecrets(): void
    {
        $configuration = RuntimeConfiguration::fromEnvironment(array(
            'CI_ENV' => 'production',
            'APP_BASE_URL' => 'https://thoth.example',
            'APP_ENCRYPTION_KEY' => 'production-encryption-key',
            'DB_HOST' => 'database.example',
            'DB_USERNAME' => 'thoth-production',
            'DB_PASSWORD' => 'production-database-password',
            'DB_DATABASE' => 'thoth-production',
        ));

        self::assertSame('production', $configuration['CI_ENV']);
        self::assertSame('production-database-password', $configuration['DB_PASSWORD']);
    }
}
