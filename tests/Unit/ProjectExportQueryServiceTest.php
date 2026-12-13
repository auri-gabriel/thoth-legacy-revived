<?php

declare(strict_types=1);

final class ProjectExportQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testQueryServiceDelegatesExportReadsWithoutTransformingData(): void
	{
		$docx = new stdClass();
		$latex = new stdClass();
		$papers = array(new stdClass());
		$extra = array('num_papers' => array(3));
		$reader = new class($docx, $latex, $papers, $extra) implements ProjectExportReader {
			public function __construct(
				private object $docx,
				private object $latex,
				private array $papers,
				private array $extra
			) {
			}

			public function getDocxProject(int $projectId): object
			{
				return $this->docx;
			}

			public function getLatexProject(int $projectId): object
			{
				return $this->latex;
			}

			public function getBibPapers(int $projectId, $step): array
			{
				return $this->papers;
			}

			public function getLatexExtra(int $projectId, array $steps): array
			{
				return $this->extra;
			}
		};
		$service = new ProjectExportQueryService($reader);

		self::assertSame($docx, $service->getDocxProject(7));
		self::assertSame($latex, $service->getLatexProject(7));
		self::assertSame($papers, $service->getBibPapers(7, 'Import'));
		self::assertSame($extra, $service->getLatexExtra(7, array('Import')));
	}
}
