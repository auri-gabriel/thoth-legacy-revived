<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/ImportCommandGateway.php';

final class ImportCommandService
{
	public function __construct(
		private ImportCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function uploadBibliography(mixed $papers, mixed $database, mixed $name, int $projectId): void
	{
		$this->gateway->uploadBibliography($papers, $database, $name, $projectId);
		$this->activityLog->record('Added ' . sizeof($papers) . ' papers at ' . $database . ' for file ' . $name, 3, $projectId);
	}

	public function deleteBibliography(mixed $database, mixed $name, int $projectId): mixed
	{
		$papers = $this->gateway->deleteBibliography($database, $name, $projectId);
		$this->activityLog->record('Delete papers at ' . $database . ' for file ' . $name, 3, $projectId);

		return $papers;
	}
}
