<?php

declare(strict_types=1);

final class ProjectCreationSourceQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testAvailableProjectsQueryPreservesProjectCreationPayload(): void
	{
		$projects = array('completed project');
		$reader = new class($projects) implements ProjectCreationSourceReader {
			public function __construct(private array $projects)
			{
			}

			public function getAvailableProjects(string $email): array
			{
				return $this->projects;
			}
		};

		self::assertSame(
			$projects,
			(new ProjectCreationSourceQueryService($reader))->getAvailableProjects('user@example.test')
		);
	}
}
