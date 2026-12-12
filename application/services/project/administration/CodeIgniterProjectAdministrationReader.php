<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectAdministrationReader.php';

final class CodeIgniterProjectAdministrationReader implements ProjectAdministrationReader
{
	public function __construct(private object $projectModel)
	{
	}

	public function getEditProject(int $projectId): object
	{
		return $this->projectModel->get_project_edit($projectId);
	}

	public function getMembersPage(int $projectId): array
	{
		return array(
			'project' => $this->projectModel->get_project_members($projectId),
			'users' => $this->projectModel->get_users($projectId),
			'levels' => $this->projectModel->get_levels(),
		);
	}
}
