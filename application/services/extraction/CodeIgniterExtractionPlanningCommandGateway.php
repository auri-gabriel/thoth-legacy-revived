<?php

declare(strict_types=1);

require_once __DIR__ . '/ExtractionPlanningCommandGateway.php';

final class CodeIgniterExtractionPlanningCommandGateway implements ExtractionPlanningCommandGateway
{
	public function __construct(private object $extractionModel)
	{
	}

	public function addQuestion(mixed $id, mixed $description, mixed $type, int $projectId): void
	{
		$this->extractionModel->add_question_extraction($id, $description, $type, $projectId);
	}

	public function addOption(mixed $questionId, mixed $description, int $projectId): void
	{
		$this->extractionModel->add_option($questionId, $description, $projectId);
	}

	public function deleteQuestion(mixed $id, int $projectId): void
	{
		$this->extractionModel->delete_extraction($id, $projectId);
	}

	public function deleteOption(mixed $questionId, mixed $description, int $projectId): void
	{
		$this->extractionModel->delete_option($questionId, $description, $projectId);
	}

	public function editQuestion(mixed $id, mixed $description, mixed $type, mixed $oldId, mixed $oldType, int $projectId): void
	{
		$this->extractionModel->edit_de($id, $description, $type, $oldId, $oldType, $projectId);
	}

	public function editOption(mixed $questionId, mixed $option, mixed $oldOption, int $projectId): void
	{
		$this->extractionModel->edit_option($questionId, $option, $oldOption, $projectId);
	}
}
