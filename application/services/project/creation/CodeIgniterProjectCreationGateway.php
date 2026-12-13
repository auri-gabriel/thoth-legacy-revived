<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectCreationGateway.php';

final class CodeIgniterProjectCreationGateway implements ProjectCreationGateway
{
	public function __construct(private object $projectModel)
	{
	}

	public function createProject(string $title, string $description, string $objectives, string $email): int
	{
		return (int) $this->projectModel->create_project($title, $description, $objectives, $email);
	}
}
