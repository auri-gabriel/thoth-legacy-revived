<?php

declare(strict_types=1);

interface ExtractionStatusGateway
{
	public function updateStatus($paperId, $status, $projectId): void;
}
