<?php

declare(strict_types=1);

require_once __DIR__ . '/QualityEvaluationGateway.php';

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
		$this->gateway->selectConflictScore($paperId, $questionId, $score, $projectId);

		return $this->gateway->calculateConflictScore($paperId, $projectId);
	}
}
