<?php

declare(strict_types=1);

final class QualityPaperQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testQueryServicePreservesPaperData(): void
	{
		$paper = array('title' => 'Paper', 'answers' => array());
		$reader = new class($paper) implements QualityPaperReader {
			public function __construct(private array $paper)
			{
			}

			public function getPaper(int $paperId, int $projectId): array
			{
				return $this->paper;
			}
		};

		self::assertSame($paper, (new QualityPaperQueryService($reader))->getPaper(1, 2));
	}
}
