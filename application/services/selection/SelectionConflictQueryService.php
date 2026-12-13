<?php

declare(strict_types=1);

require_once __DIR__ . '/SelectionConflictReader.php';

final class SelectionConflictQueryService
{
	public function __construct(private SelectionConflictReader $reader)
	{
	}

	/** @return array<string, mixed> */
	public function getPaperConflict(int|string $paperId, int|string $projectId): array
	{
		return $this->reader->getPaperConflict($paperId, $projectId);
	}

	/** @return array<string, mixed> */
	public function getConflicts(int $projectId): array
	{
		return $this->reader->getConflicts($projectId);
	}
}
