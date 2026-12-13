<?php

declare(strict_types=1);

final class HealthReadinessServiceTest extends PHPUnit\Framework\TestCase
{
	public function testAvailableDatabaseProducesReadyResponse(): void
	{
		$probe = new class implements DatabaseAvailabilityProbe {
			public function isAvailable(): bool { return true; }
		};

		self::assertSame(
			array(
				'statusCode' => 200,
				'response' => array('status' => 'ready', 'service' => 'thoth'),
			),
			(new HealthReadinessService($probe))->get()
		);
	}

	public function testUnavailableDatabaseProducesUnavailableResponse(): void
	{
		$probe = new class implements DatabaseAvailabilityProbe {
			public function isAvailable(): bool { return false; }
		};

		self::assertSame(
			array(
				'statusCode' => 503,
				'response' => array('status' => 'unavailable', 'service' => 'thoth'),
			),
			(new HealthReadinessService($probe))->get()
		);
	}
}
