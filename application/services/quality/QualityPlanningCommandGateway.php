<?php

declare(strict_types=1);

interface QualityPlanningCommandGateway
{
	public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void;

	public function deleteQuestion(mixed $id, int $projectId): void;

	public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void;

	public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void;

	public function deleteScore(mixed $score, mixed $questionId, int $projectId): void;

	public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void;

	public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void;

	public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void;

	public function deleteGeneralScore(mixed $description, int $projectId): void;

	public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void;

	public function editMinimumGeneralScore(mixed $score, int $projectId): void;
}
