<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/ResearchQuestionCommandGateway.php';

final class ResearchQuestionCommandService
{
	public function __construct(
		private ResearchQuestionCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function addQuestion(mixed $id, mixed $description, int $projectId): void
	{
		$this->gateway->addQuestion($id, $description, $projectId);
		$this->activityLog->record('Added the research question ' . $id, 1, $projectId);
	}

	public function deleteQuestion(mixed $id, int $projectId): void
	{
		$this->gateway->deleteQuestion($id, $projectId);
		$this->activityLog->record('Deleted the research question ' . $id, 1, $projectId);
	}

	public function editQuestion(mixed $currentId, mixed $question, mixed $oldId, int $projectId, string $actorName): void
	{
		$this->gateway->editQuestion($currentId, $question, $oldId, $projectId);
		$this->activityLog->record($actorName . 'Edited the research_question ' . $currentId, 1, $projectId);
	}
}
