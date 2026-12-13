<?php

declare(strict_types=1);

require_once __DIR__ . '/../../libraries/domain/quality/QualityDomainException.php';
require_once __DIR__ . '/../../libraries/domain/quality/QualityStatus.php';
require_once __DIR__ . '/../../libraries/domain/quality/QualityEvaluation.php';
require_once __DIR__ . '/../../libraries/domain/quality/QualityEvaluator.php';

/**
* Calculates a quality score and status from already loaded answers.
*/
final class QualityScoreCalculator
{
	public const ACCEPTED = QualityStatus::ACCEPTED;
	public const REJECTED = QualityStatus::REJECTED;
	public const UNCLASSIFIED = QualityStatus::UNCLASSIFIED;

	public function __construct(private ?QualityEvaluator $evaluator = null)
	{
		$this->evaluator ??= new QualityEvaluator();
	}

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
		$evaluation = $this->evaluator->evaluate(
			$answers,
			$weights,
			$minimumAnswers,
			$minimumProjectScore,
			$expectedAnswers
		);

		return array(
			'score' => $evaluation->score(),
			'status' => $evaluation->status()->value(),
		);
	}
}
