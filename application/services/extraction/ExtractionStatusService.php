<?php

declare(strict_types=1);

require_once __DIR__ . '/ExtractionStatusGateway.php';
require_once __DIR__ . '/../../libraries/domain/Paper.php';
require_once __DIR__ . '/../../libraries/domain/extraction/ExtractionDomainException.php';
require_once __DIR__ . '/../../libraries/domain/extraction/ExtractionCompletionStatus.php';

final class ExtractionStatusService
{
	public function __construct(private ExtractionStatusGateway $gateway)
	{
	}

	public function updateStatus(int|string $paperId, mixed $status, int|string $projectId): void
	{
		(new Paper())->set_id($paperId);
		if ((!is_int($status) && !is_string($status)) || (is_string($status) && trim($status) === '')) {
			throw new ExtractionDomainException('Extraction completion status is invalid.');
		}
		ExtractionCompletionStatus::fromPersisted($status);

		$this->gateway->updateStatus($paperId, $status, $projectId);
	}
}
