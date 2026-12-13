<?php

declare(strict_types=1);

interface LatexExportDataReader
{
	public function getPaperCount(int $projectId): int;

	/** @return array<string, int> */
	public function getSelectionPaperCounts(int $projectId): array;

	/** @return object[] */
	public function getQualityPapers(int $projectId): array;

	/** @return object[] */
	public function getQualityScores(int $projectId): array;
}
