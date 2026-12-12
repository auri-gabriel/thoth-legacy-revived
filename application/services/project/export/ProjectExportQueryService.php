<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectExportReader.php';

final class ProjectExportQueryService
{
	public function __construct(private ProjectExportReader $reader)
	{
	}

	public function getDocxProject(int $projectId): object
	{
		return $this->reader->getDocxProject($projectId);
	}

	public function getLatexProject(int $projectId): object
	{
		return $this->reader->getLatexProject($projectId);
	}

	/** @return object[] */
	public function getBibPapers(int $projectId, mixed $step): array
	{
		return $this->reader->getBibPapers($projectId, $step);
	}

	/**
	 * @param string[] $steps
	 * @return array<string, mixed>
	 */
	public function getLatexExtra(int $projectId, array $steps): array
	{
		return $this->reader->getLatexExtra($projectId, $steps);
	}
}
