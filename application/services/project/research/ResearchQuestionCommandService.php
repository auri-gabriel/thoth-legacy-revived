<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/ResearchQuestionCommandGateway.php';
require_once __DIR__ . '/../../../libraries/domain/ResearchQuestion.php';

final class ResearchQuestionCommandService
{
	public function __construct(
		private ResearchQuestionCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function addQuestion(mixed $id, mixed $description, int $projectId): void
	{
		$this->validateQuestion($id, $description);
		$this->gateway->addQuestion($id, $description, $projectId);
		$this->activityLog->record('Added the research question ' . $id, 1, $projectId);
	}

	public function deleteQuestion(mixed $id, int $projectId): void
	{
		$this->validateQuestionId($id);
		$this->gateway->deleteQuestion($id, $projectId);
		$this->activityLog->record('Deleted the research question ' . $id, 1, $projectId);
	}

	public function editQuestion(mixed $currentId, mixed $question, mixed $oldId, int $projectId, string $actorName): void
	{
		$this->validateQuestion($currentId, $question);
		$this->validateQuestionId($oldId);
		$this->gateway->editQuestion($currentId, $question, $oldId, $projectId);
		$this->activityLog->record($actorName . 'Edited the research_question ' . $currentId, 1, $projectId);
	}

	private function validateQuestion(mixed $id, mixed $description): void
	{
		(new ResearchQuestion())
			->set_id($id)
			->set_description($description);
	}

	private function validateQuestionId(mixed $id): void
	{
		(new ResearchQuestion())->set_id($id);
	}
}
