<?php

declare(strict_types=1);

interface ProjectReviewReader
{
	/** @return array<string, mixed> */
	public function getSelectionReview(int $projectId): array;

	/** @return array<string, mixed> */
	public function getQualityReview(int $projectId): array;
}
