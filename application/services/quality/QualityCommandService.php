<?php

declare(strict_types=1);

require_once __DIR__ . '/QualityCommandGateway.php';
require_once __DIR__ . '/../../libraries/domain/Paper.php';
require_once __DIR__ . '/../../libraries/domain/quality/QualityDomainException.php';
require_once __DIR__ . '/../../libraries/domain/quality/QualityStatus.php';

final class QualityCommandService
{
	public function __construct(private QualityCommandGateway $gateway)
	{
	}

	public function editStatus(int|string $paperId, mixed $status, int|string $projectId): void
	{
		$this->validatePaperStatus($paperId, $status);
		$this->gateway->editStatus($paperId, $status, $projectId);
	}

	public function updateNote(int|string $paperId, mixed $note, int|string $projectId): void
	{
		$this->validatePaperId($paperId);
		$this->gateway->updateNote($paperId, $note, $projectId);
	}

	public function resolveConflict(int|string $paperId, mixed $status, int|string $projectId): void
	{
		$this->validatePaperStatus($paperId, $status);
		$this->gateway->resolveConflict($paperId, $status, $projectId);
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
			throw new QualityDomainException('Quality status must be an integer.');
		}

		QualityStatus::fromPersisted($status);
	}
}
