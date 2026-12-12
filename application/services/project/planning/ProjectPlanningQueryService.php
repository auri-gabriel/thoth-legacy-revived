<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectPlanningReader.php';

final class ProjectPlanningQueryService
{
	public function __construct(private ProjectPlanningReader $reader)
	{
	}

	/**
	* @return array{project: object, languages: array<int, mixed>, study_types: array<int, mixed>, databases: array<int, mixed>, rules: array<int, mixed>, question_types: array<int, mixed>}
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
