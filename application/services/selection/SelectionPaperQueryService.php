<?php

declare(strict_types=1);

require_once __DIR__ . '/SelectionPaperReader.php';

final class SelectionPaperQueryService
{
	public function __construct(private SelectionPaperReader $reader)
	{
	}

	/** @return array<string, mixed> */
	public function getPaper(int $paperId, int $projectId): array
	{
		return $this->reader->getPaper($paperId, $projectId);
	}
}
