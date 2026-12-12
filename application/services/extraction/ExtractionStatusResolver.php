<?php

declare(strict_types=1);

/**
* Resolves extraction completion from configured and answered questions.
*/
final class ExtractionStatusResolver
{
	public const ACCEPTED = 1;
	public const REJECTED = 2;

	/**
	* @return array{change: bool, status: int}
	*/
	public function resolve(int $configuredQuestions, int $answeredQuestions, int|string $oldStatus): array
	{
		$status = $configuredQuestions === $answeredQuestions
			? self::ACCEPTED
			: self::REJECTED;

		return array(
			'change' => (int) $oldStatus !== $status,
			'status' => $status,
		);
	}
}
