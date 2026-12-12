<?php

declare(strict_types=1);

require_once __DIR__ . '/ExtractionStatusGateway.php';

final class ExtractionStatusService
{
	public function __construct(private ExtractionStatusGateway $gateway)
	{
	}

	public function updateStatus(int|string $paperId, mixed $status, int|string $projectId): void
	{
		$this->gateway->updateStatus($paperId, $status, $projectId);
	}
}
