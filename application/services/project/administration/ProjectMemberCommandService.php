<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/ProjectMemberCommandGateway.php';

final class ProjectMemberCommandService
{
	public function __construct(
		private ProjectMemberCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function addMember(string $email, string $level, int $projectId): string
	{
		$name = $this->gateway->addMember($email, $level, $projectId);
		$this->activityLog->record('Added member ' . $email, 1, $projectId);

		return $name;
	}

	public function deleteMember(string $email, int $projectId): void
	{
		$this->gateway->deleteMember($email, $projectId);
		$this->activityLog->record('Deleted member ' . $email, 1, null);
	}

	public function editLevel(string $email, string $level, int $projectId): void
	{
		$this->gateway->editLevel($email, $level, $projectId);
		$this->activityLog->record('Edit level ' . $level . ' member ' . $email, 1, null);
	}
}
