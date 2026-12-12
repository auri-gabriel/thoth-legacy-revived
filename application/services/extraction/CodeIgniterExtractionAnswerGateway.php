<?php

declare(strict_types=1);

require_once __DIR__ . '/ExtractionAnswerGateway.php';

final class CodeIgniterExtractionAnswerGateway implements ExtractionAnswerGateway
{
	public function __construct(private object $extractionModel)
	{
	}

	public function editText(int|string $paperNumber, int|string $questionId, mixed $text, mixed $oldStatus, int|string $projectId): array
	{
		return $this->extractionModel->edit_txt_qe(
			$paperNumber,
			$questionId,
			$text,
			$oldStatus,
			$projectId
		);
	}

	public function editOption(int|string $paperNumber, int|string $questionId, mixed $option, mixed $oldStatus, int|string $projectId): array
	{
		return $this->extractionModel->edit_op_qe(
			$paperNumber,
			$questionId,
			$option,
			$oldStatus,
			$projectId
		);
	}

	public function editCheck(int|string $paperNumber, int|string $questionId, mixed $option, mixed $oldStatus, int|string $projectId): array
	{
		return $this->extractionModel->edit_check_qe(
			$paperNumber,
			$questionId,
			$option,
			$oldStatus,
			$projectId
		);
	}
}
