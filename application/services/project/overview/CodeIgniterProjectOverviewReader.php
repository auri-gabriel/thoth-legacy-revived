<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectOverviewReader.php';

final class CodeIgniterProjectOverviewReader implements ProjectOverviewReader
{
	public function __construct(private object $projectModel)
	{
	}

	public function getOverview(int $projectId): object
	{
		return $this->projectModel->get_project_overview($projectId);
	}

	public function getLogs(int $projectId): array
	{
		return $this->projectModel->get_logs_project($projectId);
	}
}
