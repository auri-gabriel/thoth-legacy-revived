<?php

declare(strict_types=1);

interface SelectionEvaluationGateway
{
	public function selectCriteria(int|string $paperId, int|string $criteriaId, int|string $projectId): void;
	public function deselectCriteria(int|string $paperId, int|string $criteriaId, int|string $projectId): void;

	/** @return array<int, SelectionCriterion> */
	public function getCriteria(int|string $projectId, string $type): array;

	/** @return array{inclusion: array<int, SelectionCriterion>, exclusion: array<int, SelectionCriterion>} */
	public function getEvaluationCriteria(int|string $paperId, int|string $projectId): array;

	public function getInclusionRule(int|string $projectId): string;
	public function getExclusionRule(int|string $projectId): string;
	public function editStatusSelection(int|string $paperId, int|string $status, int|string $projectId): void;
}
