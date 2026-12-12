<?php

declare(strict_types=1);

/**
 * Loads the optional model data required by selected LaTeX export sections.
 */
final class LatexExportDataService
{
    /**
     * @param object $projectModel Model adapter with the required read methods.
     * @param string[] $steps
     * @return array<string, mixed>
     */
    public function load(object $projectModel, int $projectId, array $steps): array
    {
        $extra = array();

        foreach ($steps as $step) {
            switch ($step) {
                case 'Import':
                    $extra['num_papers'] = $projectModel->get_num_papers($projectId);
                    break;

                case 'Selection':
                    $extra['cont_papers'] = $projectModel->count_papers_by_status_sel($projectId);
                    break;

                case 'Quality':
                    $extra['papers'] = $projectModel->get_papers_qa_latex($projectId);
                    $extra['qas_score'] = $projectModel->get_evaluation_qa_latex($projectId);
                    break;
            }
        }

        return $extra;
    }
}
