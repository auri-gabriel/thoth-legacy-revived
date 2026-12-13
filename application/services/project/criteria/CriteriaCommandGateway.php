<?php

declare(strict_types=1);

interface CriteriaCommandGateway
{
	public function editExclusionRule(mixed $rule, int $projectId): void;

	public function editInclusionRule(mixed $rule, int $projectId): void;

	public function addCriteria(mixed $id, mixed $description, int $projectId, mixed $type): void;

	public function updatePreSelection(mixed $id, mixed $preSelected, int $projectId): void;

	public function deleteCriteria(mixed $id, int $projectId): void;

	public function editCriteria(mixed $oldId, mixed $newId, mixed $description, mixed $preSelected, int $projectId, mixed $newType): void;
}
