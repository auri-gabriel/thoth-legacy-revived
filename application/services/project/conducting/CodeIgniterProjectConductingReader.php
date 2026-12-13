<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectConductingReader.php';

final class CodeIgniterProjectConductingReader implements ProjectConductingReader
{
	public function __construct(private object $projectModel)
	{
	}

	public function getConductingData(int $projectId): array
	{
		return array(
			'project' => $this->projectModel->get_project_selection($projectId),
			'bib' => $this->projectModel->get_name_bibs($projectId),
			'num_papers' => $this->projectModel->get_num_papers($projectId),
			'count_papers' => $this->projectModel->count_papers_sel_by_user($projectId),
			'criterias' => $this->projectModel->get_evaluation_selection($projectId),
			'project_quality' => $this->projectModel->get_project_quality($projectId),
			'count_papers_qa' => $this->projectModel->count_papers_qa_by_user($projectId),
			'qas_score' => $this->projectModel->get_evaluation_qa($projectId),
			'count_papers_extraction' => $this->projectModel->count_papers_extraction($projectId),
			'project_extraction' => $this->projectModel->get_project_extraction($projectId),
		);
	}
}
