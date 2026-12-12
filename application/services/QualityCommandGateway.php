<?php

declare(strict_types=1);

interface QualityCommandGateway
{
	public function editStatus($paperId, $status, $projectId): void;

	public function updateNote($paperId, $note, $projectId): void;

	public function resolveConflict($paperId, $status, $projectId): void;
}
