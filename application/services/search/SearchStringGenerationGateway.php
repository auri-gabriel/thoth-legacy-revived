<?php

declare(strict_types=1);

interface SearchStringGenerationGateway
{
	/** @return array<int, object> */
	public function getTerms(int $projectId): array;

	public function getProjectDatabaseId(string $database, int $projectId): mixed;

	public function save(string $searchString, mixed $projectDatabaseId): void;

	public function saveGeneric(string $searchString, int $projectId): void;
}
