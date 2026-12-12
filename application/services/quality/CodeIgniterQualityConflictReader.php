<?php

declare(strict_types=1);

require_once __DIR__ . '/QualityConflictReader.php';

final class CodeIgniterQualityConflictReader implements QualityConflictReader
{
	public function __construct(private object $qualityModel)
	{
	}

	public function getPaperConflict($paperId, $projectId): array
	{
		return $this->qualityModel->get_paper_conflict($paperId, $projectId);
	}

	public function getConflicts(int $projectId): array
	{
		return $this->qualityModel->get_conflicts($projectId);
	}
}
