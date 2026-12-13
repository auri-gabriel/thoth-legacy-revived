<?php

declare(strict_types=1);

/**
 * Resolves extraction completion from configured and answered question counts.
 */
final class ExtractionCompletionPolicy
{
	public function resolve(int $configuredQuestions, int $answeredQuestions): ExtractionCompletionStatus
	{
		if ($configuredQuestions < 0 || $answeredQuestions < 0) {
			throw new ExtractionDomainException('Extraction question counts must not be negative.');
		}

		$status = $configuredQuestions === $answeredQuestions
			? ExtractionCompletionStatus::ACCEPTED
			: ExtractionCompletionStatus::REJECTED;

		return ExtractionCompletionStatus::fromPersisted($status);
	}
}
