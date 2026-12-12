<?php

declare(strict_types=1);

interface ExtractionAnswerGateway
{
	/** @return array<string, mixed> */
	public function editText($paperNumber, $questionId, $text, $oldStatus, $projectId): array;

	/** @return array<string, mixed> */
	public function editOption($paperNumber, $questionId, $option, $oldStatus, $projectId): array;

	/** @return array<string, mixed> */
	public function editCheck($paperNumber, $questionId, $option, $oldStatus, $projectId): array;
}
