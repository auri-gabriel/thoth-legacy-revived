<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/CriteriaCommandGateway.php';

final class CriteriaCommandService
{
	public function __construct(
		private CriteriaCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function editExclusionRule(mixed $rule, int $projectId): void
	{
		$this->gateway->editExclusionRule($rule, $projectId);
		$this->activityLog->record('Edited exclusion rule', 1, $projectId);
	}

	public function editInclusionRule(mixed $rule, int $projectId): void
	{
		$this->gateway->editInclusionRule($rule, $projectId);
		$this->activityLog->record('Edited inclusion rule', 1, $projectId);
	}

	public function addCriteria(mixed $id, mixed $description, int $projectId, mixed $type): void
	{
		$this->gateway->addCriteria($id, $description, $projectId, $type);
		$this->activityLog->record('Added inclusion criteria ' . $id, 1, $projectId);
	}

	public function updatePreSelection(mixed $id, mixed $preSelected, int $projectId, string $actorName): void
	{
		$this->gateway->updatePreSelection($id, $preSelected, $projectId);
		$activity = $preSelected ? 'Selected criteria ' . $id : $actorName . ' deselected criteria ' . $id;
		$this->activityLog->record($activity, 1, $projectId);
	}

	public function deleteCriteria(mixed $id, int $projectId): void
	{
		$this->gateway->deleteCriteria($id, $projectId);
		$this->activityLog->record('Deleted criteria ' . $id, 1, $projectId);
	}

	public function editCriteria(mixed $oldId, mixed $newId, mixed $description, mixed $preSelected, int $projectId, mixed $newType): void
	{
		$this->gateway->editCriteria($oldId, $newId, $description, $preSelected, $projectId, $newType);
		$this->activityLog->record('Updated criteria ' . $newId, 1, $projectId);
	}
}
