<?php

declare(strict_types=1);

require_once __DIR__ . '/ActivityLogWriter.php';

final class CodeIgniterActivityLogWriter implements ActivityLogWriter
{
	public function __construct(private object $userModel)
	{
	}

	public function record(string $activity, int $module, ?int $projectId): void
	{
		$this->userModel->insert_log($activity, $module, $projectId);
	}
}
