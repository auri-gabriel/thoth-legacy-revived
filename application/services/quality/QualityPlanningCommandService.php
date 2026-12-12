<?php

declare(strict_types=1);

require_once __DIR__ . '/../shared/ActivityLogWriter.php';
require_once __DIR__ . '/QualityPlanningCommandGateway.php';

final class QualityPlanningCommandService
{
	public function __construct(
		private QualityPlanningCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void
	{
		$this->gateway->addQuestion($id, $question, $weight, $projectId);
		$this->activityLog->record('Added the question quality ' . $id, 1, $projectId);
	}

	public function deleteQuestion(mixed $id, int $projectId): void
	{
		$this->gateway->deleteQuestion($id, $projectId);
		$this->activityLog->record('Deleted the question quality ' . $id, 1, $projectId);
	}

	public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void
	{
		$this->gateway->addScore($scoreRule, $score, $description, $projectId, $questionId);
		$this->activityLog->record('Added the score quality ' . $scoreRule, 1, $projectId);
	}

	public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void
	{
		$this->gateway->editMinimumQuestionScore($score, $questionId, $projectId);
		$this->activityLog->record('Edited the minimum score quality ' . $questionId, 1, $projectId);
	}

	public function deleteScore(mixed $score, mixed $questionId, int $projectId): void
	{
		$this->gateway->deleteScore($score, $questionId, $projectId);
		$this->activityLog->record('Deletes the score quality ' . $score, 1, $projectId);
	}

	public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void
	{
		$this->gateway->editQuestion($id, $question, $weight, $oldId, $projectId);
		$this->activityLog->record('Edited the question quality ' . $id, 1, $projectId);
	}

	public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId, string $actorName): void
	{
		$this->gateway->editScore($scoreRule, $oldScoreRule, $score, $description, $projectId, $questionId);
		$this->activityLog->record($actorName . 'Edited the score quality ' . $scoreRule, 1, $projectId);
	}

	public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void
	{
		$this->gateway->addGeneralScore($start, $end, $description, $projectId);
		$this->activityLog->record('Added general quality score ' . $description, 1, $projectId);
	}

	public function deleteGeneralScore(mixed $description, int $projectId): void
	{
		$this->gateway->deleteGeneralScore($description, $projectId);
		$this->activityLog->record('Deleted general quality score ' . $description, 1, $projectId);
	}

	public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void
	{
		$this->gateway->editGeneralScore($description, $start, $end, $oldDescription, $projectId);
		$this->activityLog->record('Edited general quality score ' . $description, 1, $projectId);
	}

	public function editMinimumGeneralScore(mixed $score, int $projectId): void
	{
		$this->gateway->editMinimumGeneralScore($score, $projectId);
		$this->activityLog->record('Edited min general quality score to approved ' . $score, 1, $projectId);
	}
}
