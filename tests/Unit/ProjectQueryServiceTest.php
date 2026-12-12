<?php

declare(strict_types=1);

final class ProjectQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testPlanningQueryPreservesPlanningViewDataContract(): void
	{
		$project = new stdClass();
		$reader = new class($project) implements ProjectPlanningReader {
			public function __construct(private object $project)
			{
			}

			public function getPlanning(int $projectId): object
			{
				return $this->project;
			}

			public function getLanguages(): array
			{
				return array('English');
			}

			public function getStudyTypes(): array
			{
				return array('Experiment');
			}

			public function getDatabases(): array
			{
				return array('Scopus');
			}

			public function getRules(): array
			{
				return array('All', 'Any');
			}

			public function getQuestionTypes(): array
			{
				return array('Text');
			}
		};

		self::assertSame(
			array(
				'project' => $project,
				'languages' => array('English'),
				'study_types' => array('Experiment'),
				'databases' => array('Scopus'),
				'rules' => array('All', 'Any'),
				'question_types' => array('Text'),
			),
			(new ProjectPlanningQueryService($reader))->get(7)
		);
	}

	public function testOverviewQueryPreservesOverviewViewDataContract(): void
	{
		$project = new stdClass();
		$reader = new class($project) implements ProjectOverviewReader {
			public function __construct(private object $project)
			{
			}

			public function getOverview(int $projectId): object
			{
				return $this->project;
			}

			public function getLogs(int $projectId): array
			{
				return array(array('activity' => 'Created'));
			}
		};

		self::assertSame(
			array(
				'project' => $project,
				'logs' => array(array('activity' => 'Created')),
			),
			(new ProjectOverviewQueryService($reader))->get(7)
		);
	}
}
