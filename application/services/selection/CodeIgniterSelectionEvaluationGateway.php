<?php

declare(strict_types=1);

require_once __DIR__ . '/SelectionEvaluationGateway.php';

final class CodeIgniterSelectionEvaluationGateway implements SelectionEvaluationGateway
{
	public function __construct(private object $selectionModel)
	{
	}

	public function selectCriteria(int|string $paperId, int|string $criteriaId, int|string $projectId): void
	{
		$this->selectionModel->selected_criteria($paperId, $criteriaId, $projectId);
	}

	public function deselectCriteria(int|string $paperId, int|string $criteriaId, int|string $projectId): void
	{
		$this->selectionModel->deselected_criteria($paperId, $criteriaId, $projectId);
	}

	public function getCriteria(int|string $projectId, string $type): array
	{
		return $this->selectionModel->get_criteria($projectId, $type);
	}

	public function getEvaluationCriteria(int|string $paperId, int|string $projectId): array
	{
		return $this->selectionModel->get_evaluation_criteria($paperId, $projectId);
	}

	public function getInclusionRule(int|string $projectId): string
	{
		return $this->selectionModel->get_inclusion_rule($projectId);
	}

	public function getExclusionRule(int|string $projectId): string
	{
		return $this->selectionModel->get_exclusion_rule($projectId);
	}

	public function editStatusSelection(int|string $paperId, int|string $status, int|string $projectId): void
	{
		$this->selectionModel->edit_status_selection($paperId, $status, $projectId);
	}
}
