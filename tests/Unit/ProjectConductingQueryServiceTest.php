<?php

declare(strict_types=1);

final class ProjectConductingQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testQueryServicePreservesConductingDataContract(): void
	{
		$data = array(
			'project' => new stdClass(),
			'bib' => array('Scopus'),
			'num_papers' => 4,
			'count_papers' => 2,
			'criterias' => array(),
			'project_quality' => new stdClass(),
			'count_papers_qa' => 1,
			'qas_score' => array(),
			'count_papers_extraction' => 0,
			'project_extraction' => new stdClass(),
		);
		$reader = new class($data) implements ProjectConductingReader {
			public function __construct(private array $data)
			{
			}

			public function getConductingData(int $projectId): array
			{
				return $this->data;
			}
		};

		self::assertSame($data, (new ProjectConductingQueryService($reader))->get(79));
	}
}
