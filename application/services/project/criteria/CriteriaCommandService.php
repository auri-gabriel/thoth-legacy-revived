<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/CriteriaCommandGateway.php';
require_once __DIR__ . '/../../../libraries/domain/selection/SelectionDomainException.php';
require_once __DIR__ . '/../../../libraries/domain/selection/SelectionRule.php';
require_once __DIR__ . '/../../../libraries/domain/InclusionCriteria.php';
require_once __DIR__ . '/../../../libraries/domain/ExclusionCriteria.php';

final class CriteriaCommandService
{
	public function __construct(
		private CriteriaCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function editExclusionRule(mixed $rule, int $projectId): void
	{
		$this->validateRule($rule);
		$this->gateway->editExclusionRule($rule, $projectId);
		$this->activityLog->record('Edited exclusion rule', 1, $projectId);
	}

	public function editInclusionRule(mixed $rule, int $projectId): void
	{
		$this->validateRule($rule);
		$this->gateway->editInclusionRule($rule, $projectId);
		$this->activityLog->record('Edited inclusion rule', 1, $projectId);
	}

	public function addCriteria(mixed $id, mixed $description, int $projectId, mixed $type): void
	{
		$this->validateCriterion($id, $description, false, $type);
		$this->gateway->addCriteria($id, $description, $projectId, $type);
		$this->activityLog->record('Added inclusion criteria ' . $id, 1, $projectId);
	}

	public function updatePreSelection(mixed $id, mixed $preSelected, int $projectId, string $actorName): void
	{
		$this->validateCriterionId($id);
		$normalizedPreSelected = $this->normalizePreSelection($preSelected);
		$this->gateway->updatePreSelection($id, $normalizedPreSelected, $projectId);
		$activity = $normalizedPreSelected ? 'Selected criteria ' . $id : $actorName . ' deselected criteria ' . $id;
		$this->activityLog->record($activity, 1, $projectId);
	}

	public function deleteCriteria(mixed $id, int $projectId): void
	{
		$this->validateCriterionId($id);
		$this->gateway->deleteCriteria($id, $projectId);
		$this->activityLog->record('Deleted criteria ' . $id, 1, $projectId);
	}

	public function editCriteria(mixed $oldId, mixed $newId, mixed $description, mixed $preSelected, int $projectId, mixed $newType): void
	{
		$this->validateCriterionId($oldId);
		$normalizedPreSelected = $this->normalizePreSelection($preSelected);
		$this->validateCriterion($newId, $description, $normalizedPreSelected, $newType);
		$this->gateway->editCriteria($oldId, $newId, $description, $normalizedPreSelected, $projectId, $newType);
		$this->activityLog->record('Updated criteria ' . $newId, 1, $projectId);
	}

	private function validateRule(mixed $rule): void
	{
		if (!is_string($rule)) {
			throw new InvalidArgumentException('Selection rule invalid.');
		}

		SelectionRule::fromName($rule);
	}

	private function validateCriterion(mixed $id, mixed $description, mixed $preSelected, mixed $type): void
	{
		$class = $this->criterionClass($type);
		(new $class())
			->set_id($id)
			->set_description($description)
			->set_pre_selected($this->normalizePreSelection($preSelected));
	}

	private function validateCriterionId(mixed $id): void
	{
		(new InclusionCriteria())->set_id($id);
	}

	private function criterionClass(mixed $type): string
	{
		return match ($type) {
			'Inclusion' => InclusionCriteria::class,
			'Exclusion' => ExclusionCriteria::class,
			default => throw new InvalidArgumentException('Criteria type invalid.'),
		};
	}

	private function normalizePreSelection(mixed $preSelected): bool
	{
		if ($preSelected === true || $preSelected === 'true') {
			return true;
		}

		if ($preSelected === false || $preSelected === 'false') {
			return false;
		}

		throw new InvalidArgumentException('Criteria pre-selection invalid.');
	}
}
