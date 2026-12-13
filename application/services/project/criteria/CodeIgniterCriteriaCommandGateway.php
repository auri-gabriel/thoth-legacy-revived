<?php

declare(strict_types=1);

require_once __DIR__ . '/CriteriaCommandGateway.php';

final class CodeIgniterCriteriaCommandGateway implements CriteriaCommandGateway
{
	public function __construct(private object $criteriaModel)
	{
	}

	public function editExclusionRule(mixed $rule, int $projectId): void
	{
		$this->criteriaModel->edit_exclusion_rule($rule, $projectId);
	}

	public function editInclusionRule(mixed $rule, int $projectId): void
	{
		$this->criteriaModel->edit_inclusion_rule($rule, $projectId);
	}

	public function addCriteria(mixed $id, mixed $description, int $projectId, mixed $type): void
	{
		$this->criteriaModel->add_criteria($id, $description, false, $projectId, $type);
	}

	public function updatePreSelection(mixed $id, mixed $preSelected, int $projectId): void
	{
		$this->criteriaModel->selected_pre_select($id, $preSelected, $projectId);
	}

	public function deleteCriteria(mixed $id, int $projectId): void
	{
		$this->criteriaModel->delete_criteria($id, $projectId);
	}

	public function editCriteria(mixed $oldId, mixed $newId, mixed $description, mixed $preSelected, int $projectId, mixed $newType): void
	{
		$this->criteriaModel->update_criteria($oldId, $newId, $description, $preSelected, $projectId, $newType);
	}
}
