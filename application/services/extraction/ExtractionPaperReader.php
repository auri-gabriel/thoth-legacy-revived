<?php

declare(strict_types=1);

interface ExtractionPaperReader
{
	/** @return array<string, mixed> */
	public function getPaper(int $paperId, int $projectId): array;
}
