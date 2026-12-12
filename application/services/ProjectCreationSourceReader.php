<?php

declare(strict_types=1);

interface ProjectCreationSourceReader
{
	/** @return array */
	public function getAvailableProjects(string $email): array;
}
