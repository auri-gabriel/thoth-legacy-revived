<?php

declare(strict_types=1);

require_once __DIR__ . '/../shared/ActivityLogWriter.php';
require_once __DIR__ . '/ExtractionPlanningCommandGateway.php';
require_once __DIR__ . '/../../libraries/domain/QuestionExtraction.php';

final class ExtractionPlanningCommandService
{
	public function __construct(
		private ExtractionPlanningCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function addQuestion(mixed $id, mixed $description, mixed $type, int $projectId): void
	{
		$this->validateQuestion($id, $description, $type);
		$this->gateway->addQuestion($id, $description, $type, $projectId);
		$this->activityLog->record('Added question extraction ' . $id, 1, $projectId);
	}

	public function addOption(mixed $questionId, mixed $description, int $projectId): void
	{
		$this->validateOption($questionId, $description);
		$this->gateway->addOption($questionId, $description, $projectId);
		$this->activityLog->record('Added option to question extraction ' . $questionId, 1, $projectId);
	}

	public function deleteQuestion(mixed $id, int $projectId): void
	{
		$this->validateQuestionId($id);
		$this->gateway->deleteQuestion($id, $projectId);
		$this->activityLog->record('Deleted question extraction ' . $id, 1, $projectId);
	}

	public function deleteOption(mixed $questionId, mixed $description, int $projectId): void
	{
		$this->validateOption($questionId, $description);
		$this->gateway->deleteOption($questionId, $description, $projectId);
		$this->activityLog->record('Deleted option to question extraction ' . $questionId, 1, $projectId);
	}

	public function editQuestion(mixed $id, mixed $description, mixed $type, mixed $oldId, mixed $oldType, int $projectId): void
	{
		$this->validateQuestion($id, $description, $type);
		$this->validateQuestionId($oldId);
		$this->validateQuestionType($oldType);
		$this->gateway->editQuestion($id, $description, $type, $oldId, $oldType, $projectId);
		$this->activityLog->record('Edited question extraction ' . $id, 1, $projectId);
	}

	public function editOption(mixed $questionId, mixed $option, mixed $oldOption, int $projectId): void
	{
		$this->validateOption($questionId, $option);
		$this->validateOption($questionId, $oldOption);
		$this->gateway->editOption($questionId, $option, $oldOption, $projectId);
		$this->activityLog->record('Edited option to question extraction' . $questionId, 1, $projectId);
	}

	private function validateQuestion(mixed $id, mixed $description, mixed $type): void
	{
		(new QuestionExtraction())
			->set_id($id)
			->set_description($description)
			->set_type($type);
	}

	private function validateQuestionId(mixed $id): void
	{
		(new QuestionExtraction())->set_id($id);
	}

	private function validateQuestionType(mixed $type): void
	{
		(new QuestionExtraction())->set_type($type);
	}

	private function validateOption(mixed $questionId, mixed $description): void
	{
		(new QuestionExtraction())
			->set_id($questionId)
			->set_options($description);
	}
}
