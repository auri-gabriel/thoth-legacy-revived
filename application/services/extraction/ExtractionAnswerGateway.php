<?php

declare(strict_types=1);

interface ExtractionAnswerGateway
{
	/** @return array<string, mixed> */
	public function editText(int|string $paperNumber, int|string $questionId, mixed $text, mixed $oldStatus, int|string $projectId): array;

	/** @return array<string, mixed> */
	public function editOption(int|string $paperNumber, int|string $questionId, mixed $option, mixed $oldStatus, int|string $projectId): array;

	/** @return array<string, mixed> */
	public function editCheck(int|string $paperNumber, int|string $questionId, mixed $option, mixed $oldStatus, int|string $projectId): array;
}
