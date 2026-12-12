<?php

declare(strict_types=1);

interface ImportCommandGateway
{
	public function uploadBibliography(mixed $papers, mixed $database, mixed $name, int $projectId): void;

	public function deleteBibliography(mixed $database, mixed $name, int $projectId): mixed;
}
