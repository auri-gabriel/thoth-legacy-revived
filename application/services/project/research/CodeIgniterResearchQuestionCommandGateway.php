<?php

declare(strict_types=1);

require_once __DIR__ . '/ResearchQuestionCommandGateway.php';

final class CodeIgniterResearchQuestionCommandGateway implements ResearchQuestionCommandGateway
{
	public function __construct(private object $researchModel)
	{
	}

	public function addQuestion(mixed $id, mixed $description, int $projectId): void
	{
		$this->researchModel->add_research_question($id, $description, $projectId);
	}

	public function deleteQuestion(mixed $id, int $projectId): void
	{
		$this->researchModel->delete_research_question($id, $projectId);
	}

	public function editQuestion(mixed $currentId, mixed $question, mixed $oldId, int $projectId): void
	{
		$this->researchModel->edit_research_question($currentId, $question, $oldId, $projectId);
	}
}
