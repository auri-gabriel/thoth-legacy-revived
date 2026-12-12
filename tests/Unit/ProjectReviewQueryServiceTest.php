<?php

declare(strict_types=1);

final class ProjectReviewQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testQueryServicePreservesReviewDataContracts(): void
	{
		$selection = array('project' => new stdClass(), 'conflicts' => array());
		$quality = array('project' => new stdClass(), 'conflicts' => array());
		$reader = new class($selection, $quality) implements ProjectReviewReader {
			public function __construct(private array $selection, private array $quality)
			{
			}

			public function getSelectionReview(int $projectId): array
			{
				return $this->selection;
			}

			public function getQualityReview(int $projectId): array
			{
				return $this->quality;
			}
		};
		$service = new ProjectReviewQueryService($reader);

		self::assertSame($selection, $service->getSelectionReview(79));
		self::assertSame($quality, $service->getQualityReview(79));
	}
}
