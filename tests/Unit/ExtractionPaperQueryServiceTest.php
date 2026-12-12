<?php

declare(strict_types=1);

final class ExtractionPaperQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testQueryServicePreservesPaperData(): void
	{
		$paper = array('abstract' => 'Abstract', 'text' => array());
		$reader = new class($paper) implements ExtractionPaperReader {
			public function __construct(private array $paper)
			{
			}

			public function getPaper(int $paperId, int $projectId): array
			{
				return $this->paper;
			}
		};

		self::assertSame($paper, (new ExtractionPaperQueryService($reader))->getPaper(1, 2));
	}
}
