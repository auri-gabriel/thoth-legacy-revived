<?php

declare(strict_types=1);

require_once __DIR__ . '/SearchStringGenerationGateway.php';

final class CodeIgniterSearchStringGenerationGateway implements SearchStringGenerationGateway
{
	public function __construct(private object $searchStringModel)
	{
	}

	/** @return array<int, object> */
	public function getTerms(int $projectId): array
	{
		return $this->searchStringModel->get_terms_and_syn($projectId);
	}

	public function getProjectDatabaseId(string $database, int $projectId): mixed
	{
		return $this->searchStringModel->get_id_project_database($database, $projectId);
	}

	public function save(string $searchString, mixed $projectDatabaseId): void
	{
		$this->searchStringModel->generate_string($searchString, $projectDatabaseId);
	}

	public function saveGeneric(string $searchString, int $projectId): void
	{
		$this->searchStringModel->generate_string_generic($searchString, $projectId);
	}
}
