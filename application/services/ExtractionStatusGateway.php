<?php

declare(strict_types=1);

interface ExtractionStatusGateway
{
	public function updateStatus(int|string $paperId, mixed $status, int|string $projectId): void;
}
