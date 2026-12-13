<?php

declare(strict_types=1);

final class ProjectReportingQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testReportingQueryReturnsReaderContractWithoutTransformingData(): void
	{
		$report = array(
			'project' => new stdClass(),
			'activity_categories' => array('January'),
			'activity_series' => array(1),
			'papers' => array(),
		);
		$reader = new class($report) implements ProjectReportingReader {
			public function __construct(private array $report)
			{
			}

			public function getReport(int $projectId): array
			{
				return $this->report;
			}
		};

		self::assertSame($report, (new ProjectReportingQueryService($reader))->get(7));
	}
}
