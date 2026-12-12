<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectReviewReader.php';

final class CodeIgniterProjectReviewReader implements ProjectReviewReader
{
	public function __construct(
		private object $projectModel,
		private SelectionConflictQueryService $selectionConflicts,
		private QualityConflictQueryService $qualityConflicts
	) {
	}

	public function getSelectionReview(int $projectId): array
	{
		return array(
			'project' => $this->projectModel->get_project_reviewer_selection($projectId),
			'count_project' => $this->projectModel->count_papers_by_status_sel($projectId),
			'count_papers' => $this->projectModel->count_papers_reviewer($projectId),
			'status' => $this->projectModel->get_status(),
			'conflicts' => $this->selectionConflicts->getConflicts($projectId),
		);
	}

	public function getQualityReview(int $projectId): array
	{
		return array(
			'project' => $this->projectModel->get_project_quality($projectId),
			'count_project' => $this->projectModel->count_papers_by_status_qa($projectId),
			'count_papers' => $this->projectModel->count_papers_reviewer_qa($projectId),
			'status' => $this->projectModel->get_status_qa(),
			'conflicts' => $this->qualityConflicts->getConflicts($projectId),
		);
	}
}
