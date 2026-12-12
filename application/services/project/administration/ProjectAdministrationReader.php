<?php

declare(strict_types=1);

interface ProjectAdministrationReader
{
	public function getEditProject(int $projectId): object;

	/** @return array<string, mixed> */
	public function getMembersPage(int $projectId): array;
}
