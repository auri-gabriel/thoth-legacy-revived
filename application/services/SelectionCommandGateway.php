<?php

declare(strict_types=1);

interface SelectionCommandGateway
{
	public function editStatus($paperId, $status, $projectId): void;

	/** @param array<int, mixed> $paperIds */
	public function editStatusForPapers(array $paperIds, $status, $projectId): void;

	public function resolveConflict($paperId, $status, $projectId): void;

	public function updateNote($paperId, $note, $projectId): void;
}
