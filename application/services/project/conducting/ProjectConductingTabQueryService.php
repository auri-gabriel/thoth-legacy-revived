<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectConductingTabReader.php';

final class ProjectConductingTabQueryService
{
	public function __construct(private ProjectConductingTabReader $reader)
	{
	}

	/** @return array{project: mixed, bib: mixed, num_papers: mixed} */
	public function getImportTab(int $projectId): array { return $this->reader->getImportTab($projectId); }

	/** @return array{project: mixed, count_papers: mixed, criterias: mixed} */
	public function getSelectionTab(int $projectId): array { return $this->reader->getSelectionTab($projectId); }

	/** @return array{project_quality: mixed, count_papers_qa: mixed, qas_score: mixed} */
	public function getQualityTab(int $projectId): array { return $this->reader->getQualityTab($projectId); }

	/** @return array{project: mixed, count_papers: mixed} */
	public function getExtractionTab(int $projectId): array { return $this->reader->getExtractionTab($projectId); }
}
