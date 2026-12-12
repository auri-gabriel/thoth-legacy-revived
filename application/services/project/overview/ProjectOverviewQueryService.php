<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectOverviewReader.php';

final class ProjectOverviewQueryService
{
	public function __construct(private ProjectOverviewReader $reader)
	{
	}

	/**
	* @return array{project: object, logs: array<int, mixed>}
	*/
	public function get(int $projectId): array
	{
		return array(
			'project' => $this->reader->getOverview($projectId),
			'logs' => $this->reader->getLogs($projectId),
		);
	}
}
