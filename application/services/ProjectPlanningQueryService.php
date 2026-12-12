<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectPlanningReader.php';

final class ProjectPlanningQueryService
{
	public function __construct(private ProjectPlanningReader $reader)
	{
	}

	/**
	* @return array{project: object, languages: array, study_types: array, databases: array, rules: array, question_types: array}
	*/
	public function get(int $projectId): array
	{
		return array(
			'project' => $this->reader->getPlanning($projectId),
			'languages' => $this->reader->getLanguages(),
			'study_types' => $this->reader->getStudyTypes(),
			'databases' => $this->reader->getDatabases(),
			'rules' => $this->reader->getRules(),
			'question_types' => $this->reader->getQuestionTypes(),
		);
	}
}
