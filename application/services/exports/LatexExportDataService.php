<?php

declare(strict_types=1);

require_once __DIR__ . '/LatexExportDataReader.php';

/**
 * Loads the optional model data required by selected LaTeX export sections.
 */
final class LatexExportDataService
{
	public function __construct(private LatexExportDataReader $reader)
	{
	}

    /**
     * @param string[] $steps
     * @return array<string, mixed>
     */
	public function load(int $projectId, array $steps): array
    {
        $extra = array();

        foreach ($steps as $step) {
            switch ($step) {
                case 'Import':
					$extra['num_papers'] = $this->reader->getPaperCount($projectId);
                    break;

                case 'Selection':
					$extra['cont_papers'] = $this->reader->getSelectionPaperCounts($projectId);
                    break;

                case 'Quality':
					$extra['papers'] = $this->reader->getQualityPapers($projectId);
					$extra['qas_score'] = $this->reader->getQualityScores($projectId);
                    break;
            }
        }

        return $extra;
    }
}
