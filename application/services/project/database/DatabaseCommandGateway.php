<?php

declare(strict_types=1);

interface DatabaseCommandGateway
{
	public function addDatabase(mixed $database, int $projectId): string;

	public function deleteDatabase(mixed $database, int $projectId): void;

	public function createDatabase(mixed $database, mixed $link, int $projectId): void;
}
