<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/DatabaseCommandGateway.php';
require_once __DIR__ . '/../../../libraries/domain/Database.php';

final class DatabaseCommandService
{
	public function __construct(
		private DatabaseCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function addDatabase(mixed $database, int $projectId): string
	{
		$this->validateName($database);
		$link = $this->gateway->addDatabase($database, $projectId);
		$this->activityLog->record('Added the database ' . $database, 1, $projectId);

		return $link;
	}

	public function deleteDatabase(mixed $database, int $projectId): void
	{
		$this->validateName($database);
		$this->gateway->deleteDatabase($database, $projectId);
		$this->activityLog->record('Deleted the database ' . $database, 1, $projectId);
	}

	public function createDatabase(mixed $database, mixed $link, int $projectId): void
	{
		(new Database())
			->set_name($database)
			->set_link($link);

		$this->gateway->createDatabase($database, $link, $projectId);
		$this->activityLog->record('Added the database ' . $database, 1, $projectId);
	}

	private function validateName(mixed $database): void
	{
		(new Database())->set_name($database);
	}
}
