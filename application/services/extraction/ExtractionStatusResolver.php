<?php

declare(strict_types=1);

require_once __DIR__ . '/../../libraries/domain/extraction/ExtractionDomainException.php';
require_once __DIR__ . '/../../libraries/domain/extraction/ExtractionCompletionStatus.php';
require_once __DIR__ . '/../../libraries/domain/extraction/ExtractionCompletionPolicy.php';

/**
* Resolves extraction completion from configured and answered questions.
*/
final class ExtractionStatusResolver
{
	public const ACCEPTED = ExtractionCompletionStatus::ACCEPTED;
	public const REJECTED = ExtractionCompletionStatus::REJECTED;

	public function __construct(private ?ExtractionCompletionPolicy $policy = null)
	{
		$this->policy ??= new ExtractionCompletionPolicy();
	}

	/**
	* @return array{change: bool, status: int}
	*/
	public function resolve(int $configuredQuestions, int $answeredQuestions, int|string $oldStatus): array
	{
		$status = $this->policy->resolve($configuredQuestions, $answeredQuestions)->value();

		return array(
			'change' => (int) $oldStatus !== $status,
			'status' => $status,
		);
	}
}
