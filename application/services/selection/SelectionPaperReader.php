<?php

declare(strict_types=1);

interface SelectionPaperReader
{
	/** @return array<string, mixed> */
	public function getPaper(int $paperId, int $projectId): array;
}
