<?php

declare(strict_types=1);

/**
 * Calculates a paper-level quality score without infrastructure dependencies.
 */
final class QualityEvaluator
{
	/**
	 * @param array<int|string, mixed> $answers
	 * @param array<int|string, mixed> $weights
	 * @param array<int|string, mixed> $minimumAnswers
	 * @param array<int|string, mixed> $expectedAnswers
	 */
	public function evaluate(
		array $answers,
		array $weights,
		array $minimumAnswers,
		float|int $minimumProjectScore,
		array $expectedAnswers
	): QualityEvaluation {
		$projectMinimum = $this->number($minimumProjectScore, 'project minimum score');
		$score = 0.0;
		$rejected = false;
		foreach ($weights as $weight) {
			$this->positiveNumber($weight, 'quality weight');
		}

		foreach ($answers as $questionId => $answer) {
			if (!array_key_exists($questionId, $weights)) {
				throw new QualityDomainException('Missing quality weight for an answer.');
			}

			$answerValue = $this->number($answer, 'answer');
			$weightValue = $this->positiveNumber($weights[$questionId], 'quality weight');
			$score += $answerValue * $weightValue / 100;

			if (array_key_exists($questionId, $minimumAnswers)) {
				$minimumValue = $this->number($minimumAnswers[$questionId], 'minimum answer');
				if ($answerValue < $minimumValue) {
					$rejected = true;
				}
			}
		}

		foreach ($minimumAnswers as $questionId => $minimumAnswer) {
			if (!array_key_exists($questionId, $weights)) {
				throw new QualityDomainException('Missing quality configuration for a minimum answer.');
			}

			$this->number($minimumAnswer, 'minimum answer');
		}

		if ($score < $projectMinimum) {
			$rejected = true;
		}

		$status = !$this->hasExpectedAnswers($answers, $expectedAnswers)
			? QualityStatus::UNCLASSIFIED
			: ($rejected ? QualityStatus::REJECTED : QualityStatus::ACCEPTED);

		return new QualityEvaluation($score, QualityStatus::fromPersisted($status));
	}

	/**
	 * @param array<int|string, mixed> $answers
	 * @param array<int|string> $expectedAnswers
	 */
	private function hasExpectedAnswers(array $answers, array $expectedAnswers): bool
	{
		$expectedQuestionIds = array_fill_keys($expectedAnswers, true);

		return count($answers) === count($expectedQuestionIds)
			&& array_diff_key($answers, $expectedQuestionIds) === array()
			&& array_diff_key($expectedQuestionIds, $answers) === array();
	}

	private function number(mixed $value, string $field): float
	{
		if (is_bool($value) || !is_int($value) && !is_float($value) && !is_string($value)) {
			throw new QualityDomainException('Quality ' . $field . ' must be numeric.');
		}

		if (is_string($value) && trim($value) === '') {
			throw new QualityDomainException('Quality ' . $field . ' must be numeric.');
		}

		if (!is_numeric($value)) {
			throw new QualityDomainException('Quality ' . $field . ' must be numeric.');
		}

		$number = (float) $value;
		if (!is_finite($number)) {
			throw new QualityDomainException('Quality ' . $field . ' must be finite.');
		}

		return $number;
	}

	private function positiveNumber(mixed $value, string $field): float
	{
		$number = $this->number($value, $field);
		if ($number <= 0.0) {
			throw new QualityDomainException('Quality ' . $field . ' must be positive.');
		}

		return $number;
	}
}
