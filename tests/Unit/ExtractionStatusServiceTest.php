<?php

declare(strict_types=1);

final class ExtractionStatusServiceTest extends PHPUnit\Framework\TestCase
{
	public function testServiceDelegatesStatusUpdates(): void
	{
		$gateway = new class implements ExtractionStatusGateway {
			public array $call = array();

			public function updateStatus($paperId, $status, $projectId): void
			{
				$this->call = array($paperId, $status, $projectId);
			}
		};

		(new ExtractionStatusService($gateway))->updateStatus(1, 2, 3);

		self::assertSame(array(1, 2, 3), $gateway->call);
	}
}
