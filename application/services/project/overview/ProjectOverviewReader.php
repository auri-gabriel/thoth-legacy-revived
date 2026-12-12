<?php

declare(strict_types=1);

interface ProjectOverviewReader
{
	public function getOverview(int $projectId): object;

	/** @return array<int, mixed> */
	public function getLogs(int $projectId): array;
}
