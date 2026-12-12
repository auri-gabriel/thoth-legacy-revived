<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectAdministrationCommandGateway.php';

final class CodeIgniterProjectAdministrationCommandGateway implements ProjectAdministrationCommandGateway
{
	public function __construct(private object $projectModel)
	{
	}

	public function editProject(string $title, string $description, string $objectives, int $projectId): void
	{
		$this->projectModel->edit_project($title, $description, $objectives, $projectId);
	}

	public function deleteProject(int $projectId): void
	{
		$this->projectModel->delete_project($projectId);
	}
}
