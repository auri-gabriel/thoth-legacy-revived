<?php

declare(strict_types=1);

interface SelectionConflictReader
{
	/** @return array<string, mixed> */
	public function getPaperConflict(int|string $paperId, int|string $projectId): array;

	/** @return array<string, mixed> */
	public function getConflicts(int $projectId): array;
}
