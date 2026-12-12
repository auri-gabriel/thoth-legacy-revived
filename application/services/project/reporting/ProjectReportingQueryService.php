<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectReportingReader.php';

final class ProjectReportingQueryService
{
	public function __construct(private ProjectReportingReader $reader)
	{
	}

	/** @return array<string, mixed> */
	public function get(int $projectId): array
	{
		return $this->reader->getReport($projectId);
	}
}
