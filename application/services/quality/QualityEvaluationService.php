<?php

declare(strict_types=1);

require_once __DIR__ . '/QualityEvaluationGateway.php';
require_once __DIR__ . '/../../libraries/domain/Paper.php';
require_once __DIR__ . '/../../libraries/domain/QuestionQuality.php';
require_once __DIR__ . '/../../libraries/domain/ScoreQuality.php';

final class QualityEvaluationService
{
	public function __construct(private QualityEvaluationGateway $gateway)
	{
	}

	/** @return array<string, mixed> */
	public function evaluateMember(
		int|string $paperId,
		int|string $questionId,
		int|string $score,
		int|string $projectId
	): array {
		$this->validateEvaluationInput($paperId, $questionId, $score);
		$this->gateway->selectScore($paperId, $questionId, $score, $projectId);
		$result = $this->gateway->calculateMemberScore($paperId, $projectId);
		$this->gateway->checkStatus($paperId, $projectId);

		return $result;
	}

	/** @return array<string, mixed> */
	public function evaluateConflict(
		int|string $paperId,
		int|string $questionId,
		int|string $score,
		int|string $projectId
	): array {
		$this->validateEvaluationInput($paperId, $questionId, $score);
		$this->gateway->selectConflictScore($paperId, $questionId, $score, $projectId);

		return $this->gateway->calculateConflictScore($paperId, $projectId);
	}

	private function validateEvaluationInput(int|string $paperId, int|string $questionId, int|string $score): void
	{
		(new Paper())->set_id($paperId);
		(new QuestionQuality())->set_id($questionId);
		(new ScoreQuality())->set_score($score);
	}
}
