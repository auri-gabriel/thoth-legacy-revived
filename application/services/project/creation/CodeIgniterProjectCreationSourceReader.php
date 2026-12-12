<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectCreationSourceReader.php';

final class CodeIgniterProjectCreationSourceReader implements ProjectCreationSourceReader
{
	public function __construct(private object $userModel)
	{
	}

	public function getAvailableProjects(string $email): array
	{
		return $this->userModel->get_projects_new($email);
	}
}
