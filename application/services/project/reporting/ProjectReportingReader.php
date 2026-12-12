<?php

declare(strict_types=1);

interface ProjectReportingReader
{
	/** @return array<string, mixed> */
	public function getReport(int $projectId): array;
}
