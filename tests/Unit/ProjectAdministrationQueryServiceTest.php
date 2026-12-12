<?php

declare(strict_types=1);

final class ProjectAdministrationQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testQueryServicePreservesAdministrationData(): void
	{
		$editProject = new stdClass();
		$members = array('project' => new stdClass(), 'users' => array(), 'levels' => array(1));
		$reader = new class($editProject, $members) implements ProjectAdministrationReader {
			public function __construct(private object $editProject, private array $members)
			{
			}

			public function getEditProject(int $projectId): object
			{
				return $this->editProject;
			}

			public function getMembersPage(int $projectId): array
			{
				return $this->members;
			}
		};
		$service = new ProjectAdministrationQueryService($reader);

		self::assertSame($editProject, $service->getEditProject(79));
		self::assertSame($members, $service->getMembersPage(79));
	}
}
