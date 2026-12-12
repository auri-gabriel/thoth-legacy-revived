<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectConductingTabReader.php';

final class CodeIgniterProjectConductingTabReader implements ProjectConductingTabReader
{
	public function __construct(private object $projectModel)
	{
	}

	public function getImportTab(int $projectId): array
	{
		return array(
			'project' => $this->projectModel->get_project_selection($projectId),
			'bib' => $this->projectModel->get_name_bibs($projectId),
			'num_papers' => $this->projectModel->get_num_papers($projectId),
		);
	}

	public function getSelectionTab(int $projectId): array
	{
		return array(
			'project' => $this->projectModel->get_project_selection($projectId),
			'count_papers' => $this->projectModel->count_papers_sel_by_user($projectId),
			'criterias' => $this->projectModel->get_evaluation_selection($projectId),
		);
	}

	public function getQualityTab(int $projectId): array
	{
		return array(
			'project_quality' => $this->projectModel->get_project_quality($projectId),
			'count_papers_qa' => $this->projectModel->count_papers_qa_by_user($projectId),
			'qas_score' => $this->projectModel->get_evaluation_qa($projectId),
		);
	}

	public function getExtractionTab(int $projectId): array
	{
		return array(
			'project' => $this->projectModel->get_project_extraction($projectId),
			'count_papers' => $this->projectModel->count_papers_extraction($projectId),
		);
	}
}
