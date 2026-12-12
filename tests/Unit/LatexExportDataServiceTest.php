<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class LatexExportDataServiceTest extends TestCase
{
    public function testLoadsDataForSelectedSections(): void
    {
		$reader = new FakeLatexExportDataReader();

		$result = (new LatexExportDataService($reader))->load(42, array('Import', 'Selection', 'Quality'));

        self::assertSame(
            array(
                'num_papers' => 7,
                'cont_papers' => array('accepted' => 3),
                'papers' => array('paper-1'),
                'qas_score' => array('score-1'),
            ),
            $result
        );
		self::assertSame(array(42, 42, 42, 42), $reader->projectIds);
    }

    public function testIgnoresUnknownSectionsAndReturnsEmptyDataWhenNoneAreSelected(): void
    {
		$reader = new FakeLatexExportDataReader();

		self::assertSame(array(), (new LatexExportDataService($reader))->load(42, array('Unknown')));
		self::assertSame(array(), $reader->projectIds);
    }
}

final class FakeLatexExportDataReader implements LatexExportDataReader
{
    /** @var int[] */
    public array $projectIds = array();

	public function getPaperCount(int $projectId): int
    {
        $this->projectIds[] = $projectId;
        return 7;
    }

	public function getSelectionPaperCounts(int $projectId): array
    {
        $this->projectIds[] = $projectId;
        return array('accepted' => 3);
    }

	public function getQualityPapers(int $projectId): array
    {
        $this->projectIds[] = $projectId;
        return array('paper-1');
    }

	public function getQualityScores(int $projectId): array
    {
        $this->projectIds[] = $projectId;
        return array('score-1');
    }
}
