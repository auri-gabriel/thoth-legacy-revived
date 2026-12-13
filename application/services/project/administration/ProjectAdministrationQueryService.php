<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectAdministrationReader.php';

final class ProjectAdministrationQueryService
{
	public function __construct(private ProjectAdministrationReader $reader)
	{
	}

	public function getEditProject(int $projectId): object
	{
		return $this->reader->getEditProject($projectId);
	}

	/** @return array<string, mixed> */
	public function getMembersPage(int $projectId): array
	{
		return $this->reader->getMembersPage($projectId);
	}
}
