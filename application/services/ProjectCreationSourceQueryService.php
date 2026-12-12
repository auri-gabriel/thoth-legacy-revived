<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectCreationSourceReader.php';

final class ProjectCreationSourceQueryService
{
	public function __construct(private ProjectCreationSourceReader $reader)
	{
	}

	/** @return array<int, mixed> */
	public function getAvailableProjects(string $email): array
	{
		return $this->reader->getAvailableProjects($email);
	}
}
