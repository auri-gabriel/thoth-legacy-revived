<?php

declare(strict_types=1);

interface ProjectConductingReader
{
	/** @return array<string, mixed> */
	public function getConductingData(int $projectId): array;
}
