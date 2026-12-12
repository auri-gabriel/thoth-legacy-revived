<?php

declare(strict_types=1);

/**
* Calculates a quality score and status from already loaded answers.
*/
final class QualityScoreCalculator
{
	public const ACCEPTED = 1;
	public const REJECTED = 2;
	public const UNCLASSIFIED = 3;

	/**
	* @param array<int|string, int|float> $answers
	* @param array<int|string, int|float> $weights
	* @param array<int|string, int|float> $minimumAnswers
	* @param array<int|string> $expectedAnswers
	* @return array{score: float, status: int}
	*/
	public function calculate(
		array $answers,
		array $weights,
		array $minimumAnswers,
		float|int $minimumProjectScore,
		array $expectedAnswers
	): array {
		$score = 0.0;
		$status = self::ACCEPTED;

		foreach ($answers as $questionId => $answer) {
			$score += $answer * $weights[$questionId] / 100;

			if (isset($minimumAnswers[$questionId]) && $answer < $minimumAnswers[$questionId]) {
				$status = self::REJECTED;
			}
		}

		if ($score < $minimumProjectScore) {
			$status = self::REJECTED;
		}

		if (count($answers) !== count($expectedAnswers)) {
			$status = self::UNCLASSIFIED;
		}

		return array('score' => $score, 'status' => $status);
	}
}
