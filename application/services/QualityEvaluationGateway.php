<?php

declare(strict_types=1);

interface QualityEvaluationGateway
{
	public function selectScore(int|string $paperId, int|string $questionId, int|string $score, int|string $projectId): void;
	/** @return array<string, mixed> */
	public function calculateMemberScore(int|string $paperId, int|string $projectId): array;
	public function checkStatus(int|string $paperId, int|string $projectId): void;
	public function selectConflictScore(int|string $paperId, int|string $questionId, int|string $score, int|string $projectId): void;
	/** @return array<string, mixed> */
	public function calculateConflictScore(int|string $paperId, int|string $projectId): array;
}
