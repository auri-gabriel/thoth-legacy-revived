<?php

declare(strict_types=1);

interface SelectionCommandGateway
{
	public function editStatus(int|string $paperId, mixed $status, int|string $projectId): void;

	/** @param array<int, mixed> $paperIds */
	public function editStatusForPapers(array $paperIds, mixed $status, int|string $projectId): void;

	public function resolveConflict(int|string $paperId, mixed $status, int|string $projectId): void;

	public function updateNote(int|string $paperId, mixed $note, int|string $projectId): void;
}
