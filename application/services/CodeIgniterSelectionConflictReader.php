<?php

declare(strict_types=1);

require_once __DIR__ . '/SelectionConflictReader.php';

final class CodeIgniterSelectionConflictReader implements SelectionConflictReader
{
	public function __construct(private object $selectionModel)
	{
	}

	public function getPaperConflict($paperId, $projectId): array
	{
		return $this->selectionModel->get_paper_conflict($paperId, $projectId);
	}

	public function getConflicts(int $projectId): array
	{
		return $this->selectionModel->get_conflicts($projectId);
	}
}
