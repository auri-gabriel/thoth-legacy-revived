<?php

declare(strict_types=1);

final class SelectionConflictQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testQueryServiceDelegatesConflictReads(): void
	{
		$paper = array('title' => 'Paper');
		$conflicts = array('head' => array(), 'papers' => array());
		$reader = new class($paper, $conflicts) implements SelectionConflictReader {
			public function __construct(private array $paper, private array $conflicts)
			{
			}

			public function getPaperConflict($paperId, $projectId): array
			{
				return $this->paper;
			}

			public function getConflicts(int $projectId): array
			{
				return $this->conflicts;
			}
		};
		$service = new SelectionConflictQueryService($reader);

		self::assertSame($paper, $service->getPaperConflict(1, 2));
		self::assertSame($conflicts, $service->getConflicts(2));
	}
}
