<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectExportReader.php';
require_once __DIR__ . '/../../exports/LatexExportDataService.php';
require_once __DIR__ . '/../../exports/CodeIgniterLatexExportDataReader.php';

final class CodeIgniterProjectExportReader implements ProjectExportReader
{
	public function __construct(private object $projectModel)
	{
	}

	public function getDocxProject(int $projectId): object
	{
		return $this->projectModel->get_project_export($projectId);
	}

	public function getLatexProject(int $projectId): object
	{
		return $this->projectModel->get_project_export_latex($projectId);
	}

	public function getBibPapers(int $projectId, $step): array
	{
		return $this->projectModel->export_bib($projectId, $step);
	}

	public function getLatexExtra(int $projectId, array $steps): array
	{
		return (new LatexExportDataService(
			new CodeIgniterLatexExportDataReader($this->projectModel)
		))->load($projectId, $steps);
	}
}
