<?php

declare(strict_types=1);

require_once __DIR__ . '/ExtractionStatusGateway.php';

final class ExtractionStatusService
{
	public function __construct(private ExtractionStatusGateway $gateway)
	{
	}

	public function updateStatus($paperId, $status, $projectId): void
	{
		$this->gateway->updateStatus($paperId, $status, $projectId);
	}
}
