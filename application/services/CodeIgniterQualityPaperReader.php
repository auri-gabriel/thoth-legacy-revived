<?php

declare(strict_types=1);

require_once __DIR__ . '/QualityPaperReader.php';

final class CodeIgniterQualityPaperReader implements QualityPaperReader
{
	public function __construct(private object $qualityModel)
	{
	}

	public function getPaper(int $paperId, int $projectId): array
	{
		return $this->qualityModel->get_paper_qa($paperId, $projectId);
	}
}
