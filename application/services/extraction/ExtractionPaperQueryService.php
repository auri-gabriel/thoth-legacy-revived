<?php

declare(strict_types=1);

require_once __DIR__ . '/ExtractionPaperReader.php';

final class ExtractionPaperQueryService
{
	public function __construct(private ExtractionPaperReader $reader)
	{
	}

	/** @return array<string, mixed> */
	public function getPaper(int $paperId, int $projectId): array
	{
		return $this->reader->getPaper($paperId, $projectId);
	}
}
