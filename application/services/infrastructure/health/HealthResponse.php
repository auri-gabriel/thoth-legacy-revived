<?php

declare(strict_types=1);

/** Builds the safe JSON contract used by health endpoints. */
final class HealthResponse
{
    /**
     * @return array{status: string, service: string}
     */
    public static function liveness(): array
    {
        return array('status' => 'ok', 'service' => 'thoth');
    }

    /**
     * @return array{status: string, service: string}
     */
    public static function readiness(bool $databaseAvailable): array
    {
        return array(
            'status' => $databaseAvailable ? 'ready' : 'unavailable',
            'service' => 'thoth',
        );
    }
}
