<?php

declare(strict_types=1);

require_once __DIR__ . '/DatabaseCommandGateway.php';

final class CodeIgniterDatabaseCommandGateway implements DatabaseCommandGateway
{
	public function __construct(private object $databaseModel)
	{
	}

	public function addDatabase(mixed $database, int $projectId): string
	{
		return (string) $this->databaseModel->add_database($database, $projectId);
	}

	public function deleteDatabase(mixed $database, int $projectId): void
	{
		$this->databaseModel->delete_database($database, $projectId);
	}

	public function createDatabase(mixed $database, mixed $link, int $projectId): void
	{
		$this->databaseModel->new_database($database, $link, $projectId);
	}
}
