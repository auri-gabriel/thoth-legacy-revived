<?php

declare(strict_types=1);

final class ProjectConductingTabQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testTabQueriesPreserveEachPartialDataContract(): void
	{
		$reader = new class implements ProjectConductingTabReader {
			public function getImportTab(int $projectId): array { return array('project' => 'p', 'bib' => array('b'), 'num_papers' => 1); }
			public function getSelectionTab(int $projectId): array { return array('project' => 'p', 'count_papers' => 2, 'criterias' => array()); }
			public function getQualityTab(int $projectId): array { return array('project_quality' => 'q', 'count_papers_qa' => 3, 'qas_score' => array()); }
			public function getExtractionTab(int $projectId): array { return array('project' => 'e', 'count_papers' => 4); }
		};
		$service = new ProjectConductingTabQueryService($reader);

		self::assertSame(array('project' => 'p', 'bib' => array('b'), 'num_papers' => 1), $service->getImportTab(42));
		self::assertSame(array('project' => 'p', 'count_papers' => 2, 'criterias' => array()), $service->getSelectionTab(42));
		self::assertSame(array('project_quality' => 'q', 'count_papers_qa' => 3, 'qas_score' => array()), $service->getQualityTab(42));
		self::assertSame(array('project' => 'e', 'count_papers' => 4), $service->getExtractionTab(42));
	}
}
