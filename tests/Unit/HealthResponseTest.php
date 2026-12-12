<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class HealthResponseTest extends TestCase
{
    public function testLivenessResponseContainsOnlySafeFields(): void
    {
        $payload = HealthResponse::liveness();

        self::assertSame(array('status' => 'ok', 'service' => 'thoth'), $payload);
        self::assertJson(json_encode($payload));
    }

    public function testReadinessResponseUsesUnavailableStatusWhenDatabaseFails(): void
    {
        self::assertSame(
            array('status' => 'unavailable', 'service' => 'thoth'),
            HealthResponse::readiness(false)
        );
    }

    public function testReadinessResponseUsesReadyStatusWhenDatabaseIsAvailable(): void
    {
        self::assertSame(
            array('status' => 'ready', 'service' => 'thoth'),
            HealthResponse::readiness(true)
        );
    }
}
