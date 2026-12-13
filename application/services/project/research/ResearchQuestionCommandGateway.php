<?php

declare(strict_types=1);

interface ResearchQuestionCommandGateway
{
	public function addQuestion(mixed $id, mixed $description, int $projectId): void;

	public function deleteQuestion(mixed $id, int $projectId): void;

	public function editQuestion(mixed $currentId, mixed $question, mixed $oldId, int $projectId): void;
}
