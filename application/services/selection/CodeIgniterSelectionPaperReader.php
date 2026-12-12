<?php

declare(strict_types=1);

require_once __DIR__ . '/SelectionPaperReader.php';

final class CodeIgniterSelectionPaperReader implements SelectionPaperReader
{
	public function __construct(private object $selectionModel)
	{
	}

	public function getPaper(int $paperId, int $projectId): array
	{
		return $this->selectionModel->get_paper_selection($paperId, $projectId);
	}
}
