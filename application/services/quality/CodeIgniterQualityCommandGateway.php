<?php

declare(strict_types=1);

require_once __DIR__ . '/QualityCommandGateway.php';

final class CodeIgniterQualityCommandGateway implements QualityCommandGateway
{
	public function __construct(private object $qualityModel)
	{
	}

	public function editStatus(int|string $paperId, mixed $status, int|string $projectId): void
	{
		$this->qualityModel->edit_status_qa($paperId, $status, $projectId);
	}

	public function updateNote(int|string $paperId, mixed $note, int|string $projectId): void
	{
		$this->qualityModel->update_note_qa($paperId, $note, $projectId);
	}

	public function resolveConflict(int|string $paperId, mixed $status, int|string $projectId): void
	{
		$this->qualityModel->edit_status_paper($paperId, $status, $projectId);
	}
}
