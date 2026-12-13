<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectReportingReader.php';

final class CodeIgniterProjectReportingReader implements ProjectReportingReader
{
	public function __construct(private object $projectModel)
	{
	}

	public function getReport(int $projectId): array
	{
		$activity = $this->projectModel->get_act_project($projectId);

		return array(
			'project' => $this->projectModel->get_project_report($projectId),
			'databases' => $this->projectModel->get_papers_database($projectId),
			'status_selection' => $this->projectModel->get_papers_status_selection($projectId),
			'status_qa' => $this->projectModel->get_papers_status_quality($projectId),
			'funnel' => $this->projectModel->get_papers_step($projectId),
			'activity_categories' => $activity['categories'] ?? array(),
			'activity_series' => $activity['series'] ?? array(),
			'gen_score' => $this->projectModel->get_papers_score_quality($projectId),
			'extraction' => $this->projectModel->get_data_qes_select($projectId),
			'multiple' => $this->projectModel->get_data_qes_multiple($projectId),
			'count_project' => $this->projectModel->count_papers_by_status_qa($projectId),
			'papers' => $this->projectModel->get_papers_qa_visitor($projectId),
			'qas_score' => $this->projectModel->get_evaluation_qa_latex($projectId),
			'count_papers' => $this->projectModel->count_papers_reviewer_qa($projectId),
			'count_project_sel' => $this->projectModel->count_papers_by_status_sel($projectId),
			'count_papers_sel' => $this->projectModel->count_papers_reviewer($projectId),
		);
	}
}
