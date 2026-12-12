<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectReviewReader.php';

final class ProjectReviewQueryService
{
	public function __construct(private ProjectReviewReader $reader)
	{
	}

	/** @return array<string, mixed> */
	public function getSelectionReview(int $projectId): array
	{
		return $this->reader->getSelectionReview($projectId);
	}

	/** @return array<string, mixed> */
	public function getQualityReview(int $projectId): array
	{
		return $this->reader->getQualityReview($projectId);
	}
}
