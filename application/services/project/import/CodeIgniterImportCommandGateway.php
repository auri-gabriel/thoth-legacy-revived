<?php

declare(strict_types=1);

require_once __DIR__ . '/ImportCommandGateway.php';

final class CodeIgniterImportCommandGateway implements ImportCommandGateway
{
	public function __construct(private object $importModel)
	{
	}

	public function uploadBibliography(mixed $papers, mixed $database, mixed $name, int $projectId): void
	{
		$this->importModel->bib_upload($papers, $database, $name, $projectId);
	}

	public function deleteBibliography(mixed $database, mixed $name, int $projectId): mixed
	{
		return $this->importModel->delete_bib($database, $name, $projectId);
	}
}
