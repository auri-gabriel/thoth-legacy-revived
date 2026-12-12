<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class LatexExportDataServiceTest extends TestCase
{
    public function testLoadsDataForSelectedSections(): void
    {
        $model = new FakeLatexExportModel();

        $result = (new LatexExportDataService())->load($model, 42, array('Import', 'Selection', 'Quality'));

        self::assertSame(
            array(
                'num_papers' => 7,
                'cont_papers' => array('accepted' => 3),
                'papers' => array('paper-1'),
                'qas_score' => array('score-1'),
            ),
            $result
        );
        self::assertSame(array(42, 42, 42, 42), $model->projectIds);
    }

    public function testIgnoresUnknownSectionsAndReturnsEmptyDataWhenNoneAreSelected(): void
    {
        $model = new FakeLatexExportModel();

        self::assertSame(array(), (new LatexExportDataService())->load($model, 42, array('Unknown')));
        self::assertSame(array(), $model->projectIds);
    }
}

final class FakeLatexExportModel
{
    /** @var int[] */
    public array $projectIds = array();

    public function get_num_papers(int $projectId): int
    {
        $this->projectIds[] = $projectId;
        return 7;
    }

    public function count_papers_by_status_sel(int $projectId): array
    {
        $this->projectIds[] = $projectId;
        return array('accepted' => 3);
    }

    public function get_papers_qa_latex(int $projectId): array
    {
        $this->projectIds[] = $projectId;
        return array('paper-1');
    }

    public function get_evaluation_qa_latex(int $projectId): array
    {
        $this->projectIds[] = $projectId;
        return array('score-1');
    }
}
