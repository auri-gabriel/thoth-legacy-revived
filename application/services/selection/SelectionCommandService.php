<?php

declare(strict_types=1);

require_once __DIR__ . '/SelectionCommandGateway.php';
require_once __DIR__ . '/../../libraries/domain/Paper.php';
require_once __DIR__ . '/../../libraries/domain/selection/SelectionDomainException.php';
require_once __DIR__ . '/../../libraries/domain/selection/SelectionStatus.php';

final class SelectionCommandService
{
	public function __construct(private SelectionCommandGateway $gateway)
	{
	}

	public function editStatus(int|string $paperId, mixed $status, int|string $projectId): void
	{
		$this->validatePaperStatus($paperId, $status);
		$this->gateway->editStatus($paperId, $status, $projectId);
	}

	/** @param array<int, mixed> $paperIds */
	public function editStatusForPapers(array $paperIds, mixed $status, int|string $projectId): void
	{
		$this->validateStatus($status);
		foreach ($paperIds as $paperId) {
			$this->validatePaperId($paperId);
		}
		$this->gateway->editStatusForPapers($paperIds, $status, $projectId);
	}

	public function resolveConflict(int|string $paperId, mixed $status, int|string $projectId): void
	{
		$this->validatePaperStatus($paperId, $status);
		$this->gateway->resolveConflict($paperId, $status, $projectId);
	}

	public function updateNote(int|string $paperId, mixed $note, int|string $projectId): void
	{
		$this->validatePaperId($paperId);
		$this->gateway->updateNote($paperId, $note, $projectId);
	}

	private function validatePaperStatus(int|string $paperId, mixed $status): void
	{
		$this->validatePaperId($paperId);
		$this->validateStatus($status);
	}

	private function validatePaperId(mixed $paperId): void
	{
		(new Paper())->set_id($paperId);
	}

	private function validateStatus(mixed $status): void
	{
		if ((!is_int($status) && !is_string($status)) || (is_string($status) && trim($status) === '')) {
			throw new SelectionDomainException('Selection status must be an integer.');
		}

		SelectionStatus::fromPersisted($status);
	}
}
