<?php

declare(strict_types=1);

require_once __DIR__ . '/QualityEvaluationGateway.php';

final class CodeIgniterQualityEvaluationGateway implements QualityEvaluationGateway
{
	public function __construct(private object $qualityModel)
	{
	}

	public function selectScore(int|string $paperId, int|string $questionId, int|string $score, int|string $projectId): void
	{
		$this->qualityModel->selected_qa_score($paperId, $questionId, $score, $projectId);
	}

	public function calculateMemberScore(int|string $paperId, int|string $projectId): array
	{
		return $this->qualityModel->calculate_score_qa_mem($paperId, $projectId);
	}

	public function checkStatus(int|string $paperId, int|string $projectId): void
	{
		$this->qualityModel->check_status_qa($paperId, $projectId);
	}

	public function selectConflictScore(int|string $paperId, int|string $questionId, int|string $score, int|string $projectId): void
	{
		$this->qualityModel->selected_qa_score_conf($paperId, $questionId, $score, $projectId);
	}

	public function calculateConflictScore(int|string $paperId, int|string $projectId): array
	{
		return $this->qualityModel->calculate_score_qa($paperId, $projectId);
	}
}
