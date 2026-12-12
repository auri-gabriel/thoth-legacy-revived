<?php

declare(strict_types=1);

require_once __DIR__ . '/ExtractionPaperReader.php';

final class CodeIgniterExtractionPaperReader implements ExtractionPaperReader
{
	public function __construct(private object $extractionModel)
	{
	}

	public function getPaper(int $paperId, int $projectId): array
	{
		return $this->extractionModel->get_paper_ex($paperId, $projectId);
	}
}
