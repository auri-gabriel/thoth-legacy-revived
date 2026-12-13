<?php

declare(strict_types=1);

require_once __DIR__ . '/ExtractionAnswerGateway.php';
require_once __DIR__ . '/../../libraries/domain/Paper.php';
require_once __DIR__ . '/../../libraries/domain/QuestionExtraction.php';
require_once __DIR__ . '/../../libraries/domain/extraction/ExtractionDomainException.php';
require_once __DIR__ . '/../../libraries/domain/extraction/ExtractionCompletionStatus.php';

final class ExtractionAnswerService
{
	public function __construct(private ExtractionAnswerGateway $gateway)
	{
	}

	/** @return array<string, mixed> */
	public function editText(int|string $paperNumber, int|string $questionId, mixed $text, mixed $oldStatus, int|string $projectId): array
	{
		$this->validateAnswerContext($paperNumber, $questionId, $oldStatus);
		return $this->gateway->editText($paperNumber, $questionId, $text, $oldStatus, $projectId);
	}

	/** @return array<string, mixed> */
	public function editOption(int|string $paperNumber, int|string $questionId, mixed $option, mixed $oldStatus, int|string $projectId): array
	{
		$this->validateAnswerContext($paperNumber, $questionId, $oldStatus);
		return $this->gateway->editOption($paperNumber, $questionId, $option, $oldStatus, $projectId);
	}

	/** @return array<string, mixed> */
	public function editCheck(int|string $paperNumber, int|string $questionId, mixed $option, mixed $oldStatus, int|string $projectId): array
	{
		$this->validateAnswerContext($paperNumber, $questionId, $oldStatus);
		return $this->gateway->editCheck($paperNumber, $questionId, $option, $oldStatus, $projectId);
	}

	private function validateAnswerContext(int|string $paperNumber, int|string $questionId, mixed $oldStatus): void
	{
		(new Paper())->set_id($paperNumber);
		(new QuestionExtraction())->set_id($questionId);
		if ((!is_int($oldStatus) && !is_string($oldStatus)) || (is_string($oldStatus) && trim($oldStatus) === '')) {
			throw new ExtractionDomainException('Extraction completion status is invalid.');
		}
		ExtractionCompletionStatus::fromPersisted($oldStatus);
	}
}
