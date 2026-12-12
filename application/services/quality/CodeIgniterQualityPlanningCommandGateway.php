<?php

declare(strict_types=1);

require_once __DIR__ . '/QualityPlanningCommandGateway.php';

final class CodeIgniterQualityPlanningCommandGateway implements QualityPlanningCommandGateway
{
	public function __construct(private object $qualityModel)
	{
	}

	public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void
	{
		$this->qualityModel->add_qa($id, $question, $weight, $projectId);
	}

	public function deleteQuestion(mixed $id, int $projectId): void
	{
		$this->qualityModel->delete_qa($id, $projectId);
	}

	public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void
	{
		$this->qualityModel->add_score_quality($scoreRule, $score, $description, $projectId, $questionId);
	}

	public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void
	{
		$this->qualityModel->edit_min_score_qa($score, $questionId, $projectId);
	}

	public function deleteScore(mixed $score, mixed $questionId, int $projectId): void
	{
		$this->qualityModel->delete_score_quality($score, $questionId, $projectId);
	}

	public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void
	{
		$this->qualityModel->edit_qa($id, $question, $weight, $oldId, $projectId);
	}

	public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void
	{
		$this->qualityModel->edit_score_quality($scoreRule, $oldScoreRule, $score, $description, $projectId, $questionId);
	}

	public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void
	{
		$this->qualityModel->add_general_quality_score($start, $end, $description, $projectId);
	}

	public function deleteGeneralScore(mixed $description, int $projectId): void
	{
		$this->qualityModel->delete_general_quality_score($description, $projectId);
	}

	public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void
	{
		$this->qualityModel->edit_general_score($description, $start, $end, $oldDescription, $projectId);
	}

	public function editMinimumGeneralScore(mixed $score, int $projectId): void
	{
		$this->qualityModel->edit_min_score($score, $projectId);
	}
}
