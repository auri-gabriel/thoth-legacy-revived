<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectConductingReader.php';

final class ProjectConductingQueryService
{
	public function __construct(private ProjectConductingReader $reader)
	{
	}

	/** @return array<string, mixed> */
	public function get(int $projectId): array
	{
		return $this->reader->getConductingData($projectId);
	}
}
