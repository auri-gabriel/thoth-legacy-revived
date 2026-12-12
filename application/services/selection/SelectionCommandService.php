<?php

declare(strict_types=1);

require_once __DIR__ . '/SelectionCommandGateway.php';

final class SelectionCommandService
{
	public function __construct(private SelectionCommandGateway $gateway)
	{
	}

	public function editStatus(int|string $paperId, mixed $status, int|string $projectId): void
	{
		$this->gateway->editStatus($paperId, $status, $projectId);
	}

	/** @param array<int, mixed> $paperIds */
	public function editStatusForPapers(array $paperIds, mixed $status, int|string $projectId): void
	{
		$this->gateway->editStatusForPapers($paperIds, $status, $projectId);
	}

	public function resolveConflict(int|string $paperId, mixed $status, int|string $projectId): void
	{
		$this->gateway->resolveConflict($paperId, $status, $projectId);
	}

	public function updateNote(int|string $paperId, mixed $note, int|string $projectId): void
	{
		$this->gateway->updateNote($paperId, $note, $projectId);
	}
}
