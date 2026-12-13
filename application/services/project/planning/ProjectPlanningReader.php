<?php

declare(strict_types=1);

interface ProjectPlanningReader
{
	public function getPlanning(int $projectId): object;

	/** @return array<int, mixed> */
	public function getLanguages(): array;

	/** @return array<int, mixed> */
	public function getStudyTypes(): array;

	/** @return array<int, mixed> */
	public function getDatabases(): array;

	/** @return array<int, mixed> */
	public function getRules(): array;

	/** @return array<int, mixed> */
	public function getQuestionTypes(): array;
}
