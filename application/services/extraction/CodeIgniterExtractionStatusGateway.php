<?php

declare(strict_types=1);

require_once __DIR__ . '/ExtractionStatusGateway.php';

final class CodeIgniterExtractionStatusGateway implements ExtractionStatusGateway
{
	public function __construct(private object $extractionModel)
	{
	}

	public function updateStatus(int|string $paperId, mixed $status, int|string $projectId): void
	{
		$this->extractionModel->edit_status_ex($paperId, $status, $projectId);
	}
}
