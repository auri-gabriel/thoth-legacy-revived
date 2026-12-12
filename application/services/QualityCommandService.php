<?php

declare(strict_types=1);

require_once __DIR__ . '/QualityCommandGateway.php';

final class QualityCommandService
{
	public function __construct(private QualityCommandGateway $gateway)
	{
	}

	public function editStatus($paperId, $status, $projectId): void
	{
		$this->gateway->editStatus($paperId, $status, $projectId);
	}

	public function updateNote($paperId, $note, $projectId): void
	{
		$this->gateway->updateNote($paperId, $note, $projectId);
	}

	public function resolveConflict($paperId, $status, $projectId): void
	{
		$this->gateway->resolveConflict($paperId, $status, $projectId);
	}
}
