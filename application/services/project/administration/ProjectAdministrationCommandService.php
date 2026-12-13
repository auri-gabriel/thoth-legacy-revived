<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/ProjectAdministrationCommandGateway.php';
require_once __DIR__ . '/../../../libraries/domain/Project.php';

final class ProjectAdministrationCommandService
{
	public function __construct(
		private ProjectAdministrationCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function editProject(string $title, string $description, string $objectives, int $projectId): void
	{
		(new Project())
			->set_id($projectId)
			->set_title($title)
			->set_description($description)
			->set_objectives($objectives);
		$this->gateway->editProject($title, $description, $objectives, $projectId);
		$this->activityLog->record('Edited project', 1, $projectId);
	}

	public function deleteProject(int $projectId): void
	{
		(new Project())->set_id($projectId);
		$this->gateway->deleteProject($projectId);
		$this->activityLog->record('Deleted project ' . $projectId, 1, null);
	}
}
