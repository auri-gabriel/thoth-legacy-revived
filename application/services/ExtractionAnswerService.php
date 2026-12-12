<?php

declare(strict_types=1);

require_once __DIR__ . '/ExtractionAnswerGateway.php';

final class ExtractionAnswerService
{
	public function __construct(private ExtractionAnswerGateway $gateway)
	{
	}

	/** @return array<string, mixed> */
	public function editText($paperNumber, $questionId, $text, $oldStatus, $projectId): array
	{
		return $this->gateway->editText($paperNumber, $questionId, $text, $oldStatus, $projectId);
	}

	/** @return array<string, mixed> */
	public function editOption($paperNumber, $questionId, $option, $oldStatus, $projectId): array
	{
		return $this->gateway->editOption($paperNumber, $questionId, $option, $oldStatus, $projectId);
	}

	/** @return array<string, mixed> */
	public function editCheck($paperNumber, $questionId, $option, $oldStatus, $projectId): array
	{
		return $this->gateway->editCheck($paperNumber, $questionId, $option, $oldStatus, $projectId);
	}
}
