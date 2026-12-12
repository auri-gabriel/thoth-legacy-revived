<?php

declare(strict_types=1);

interface ProjectCreationSourceReader
{
	/** @return array<int, mixed> */
	public function getAvailableProjects(string $email): array;
}
