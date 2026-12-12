<?php

declare(strict_types=1);

require_once __DIR__ . '/DatabaseAvailabilityProbe.php';
require_once __DIR__ . '/HealthResponse.php';

final class HealthReadinessService
{
	public function __construct(private DatabaseAvailabilityProbe $database)
	{
	}

	/** @return array{statusCode: int, response: array{status: string, service: string}} */
	public function get(): array
	{
		$available = $this->database->isAvailable();

		return array(
			'statusCode' => $available ? 200 : 503,
			'response' => HealthResponse::readiness($available),
		);
	}
}
