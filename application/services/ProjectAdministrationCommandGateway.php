<?php

declare(strict_types=1);

interface ProjectAdministrationCommandGateway
{
	public function editProject(string $title, string $description, string $objectives, int $projectId): void;

	public function deleteProject(int $projectId): void;
}
