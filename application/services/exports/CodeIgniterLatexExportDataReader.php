<?php

declare(strict_types=1);

require_once __DIR__ . '/LatexExportDataReader.php';

final class CodeIgniterLatexExportDataReader implements LatexExportDataReader
{
	public function __construct(private object $projectModel)
	{
	}

	public function getPaperCount(int $projectId): int
	{
		return (int) $this->projectModel->get_num_papers($projectId);
	}

	public function getSelectionPaperCounts(int $projectId): array
	{
		return $this->projectModel->count_papers_by_status_sel($projectId);
	}

	public function getQualityPapers(int $projectId): array
	{
		return $this->projectModel->get_papers_qa_latex($projectId);
	}

	public function getQualityScores(int $projectId): array
	{
		return $this->projectModel->get_evaluation_qa_latex($projectId);
	}
}
