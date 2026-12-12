<?php

declare(strict_types=1);

require_once __DIR__ . '/QualityPaperReader.php';

final class QualityPaperQueryService
{
	public function __construct(private QualityPaperReader $reader)
	{
	}

	/** @return array<string, mixed> */
	public function getPaper(int $paperId, int $projectId): array
	{
		return $this->reader->getPaper($paperId, $projectId);
	}
}
