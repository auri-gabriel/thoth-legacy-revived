<?php

declare(strict_types=1);

final class SelectionPaperQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testQueryServicePreservesPaperData(): void
	{
		$paper = array('title' => 'Paper', 'criteria' => array());
		$reader = new class($paper) implements SelectionPaperReader {
			public function __construct(private array $paper)
			{
			}

			public function getPaper(int $paperId, int $projectId): array
			{
				return $this->paper;
			}
		};

		self::assertSame($paper, (new SelectionPaperQueryService($reader))->getPaper(1, 2));
	}
}
