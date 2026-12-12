<?php

declare(strict_types=1);

interface ProjectConductingTabReader
{
	/** @return array{project: mixed, bib: mixed, num_papers: mixed} */
	public function getImportTab(int $projectId): array;

	/** @return array{project: mixed, count_papers: mixed, criterias: mixed} */
	public function getSelectionTab(int $projectId): array;

	/** @return array{project_quality: mixed, count_papers_qa: mixed, qas_score: mixed} */
	public function getQualityTab(int $projectId): array;

	/** @return array{project: mixed, count_papers: mixed} */
	public function getExtractionTab(int $projectId): array;
}
