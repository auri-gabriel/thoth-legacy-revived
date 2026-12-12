<?php

declare(strict_types=1);

interface ProjectExportReader
{
	public function getDocxProject(int $projectId): object;

	public function getLatexProject(int $projectId): object;

	/** @return object[] */
	public function getBibPapers(int $projectId, mixed $step): array;

	/**
	 * @param string[] $steps
	 * @return array<string, mixed>
	 */
	public function getLatexExtra(int $projectId, array $steps): array;
}
