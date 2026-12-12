<?php

declare(strict_types=1);

interface ExtractionPlanningCommandGateway
{
	public function addQuestion(mixed $id, mixed $description, mixed $type, int $projectId): void;

	public function addOption(mixed $questionId, mixed $description, int $projectId): void;

	public function deleteQuestion(mixed $id, int $projectId): void;

	public function deleteOption(mixed $questionId, mixed $description, int $projectId): void;

	public function editQuestion(mixed $id, mixed $description, mixed $type, mixed $oldId, mixed $oldType, int $projectId): void;

	public function editOption(mixed $questionId, mixed $option, mixed $oldOption, int $projectId): void;
}
