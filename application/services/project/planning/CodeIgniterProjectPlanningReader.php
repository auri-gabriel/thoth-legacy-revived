<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectPlanningReader.php';

final class CodeIgniterProjectPlanningReader implements ProjectPlanningReader
{
	public function __construct(private object $projectModel)
	{
	}

	public function getPlanning(int $projectId): object
	{
		return $this->projectModel->get_project_planning($projectId);
	}

	public function getLanguages(): array
	{
		return $this->projectModel->get_all_languages();
	}

	public function getStudyTypes(): array
	{
		return $this->projectModel->get_all_study_types();
	}

	public function getDatabases(): array
	{
		return $this->projectModel->get_all_databases();
	}

	public function getRules(): array
	{
		return $this->projectModel->get_all_rules();
	}

	public function getQuestionTypes(): array
	{
		return $this->projectModel->get_all_types();
	}
}
