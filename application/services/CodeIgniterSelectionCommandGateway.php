<?php

declare(strict_types=1);

require_once __DIR__ . '/SelectionCommandGateway.php';

final class CodeIgniterSelectionCommandGateway implements SelectionCommandGateway
{
	public function __construct(private object $selectionModel)
	{
	}

	public function editStatus($paperId, $status, $projectId): void
	{
		$this->selectionModel->edit_status_selection($paperId, $status, $projectId);
	}

	public function editStatusForPapers(array $paperIds, $status, $projectId): void
	{
		$this->selectionModel->edit_status_selection_papers($paperIds, $status, $projectId);
	}

	public function resolveConflict($paperId, $status, $projectId): void
	{
		$this->selectionModel->edit_status_paper($paperId, $status, $projectId);
	}

	public function updateNote($paperId, $note, $projectId): void
	{
		$this->selectionModel->update_note_selection($paperId, $note, $projectId);
	}
}
