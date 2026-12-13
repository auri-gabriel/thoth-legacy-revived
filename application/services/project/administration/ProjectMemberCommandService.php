<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/ProjectMemberCommandGateway.php';
require_once __DIR__ . '/../../../libraries/domain/ProjectMemberLevel.php';
require_once __DIR__ . '/../../../libraries/domain/Project.php';
require_once __DIR__ . '/../../../libraries/domain/User.php';

final class ProjectMemberCommandService
{
	public function __construct(
		private ProjectMemberCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function addMember(string $email, string $level, int $projectId): string
	{
		$this->validateProjectId($projectId);
		$this->validateMember($email, $level);
		$name = $this->gateway->addMember($email, $level, $projectId);
		$this->activityLog->record('Added member ' . $email, 1, $projectId);

		return $name;
	}

	public function deleteMember(string $email, int $projectId): void
	{
		$this->validateProjectId($projectId);
		$this->validateEmail($email);
		$this->gateway->deleteMember($email, $projectId);
		$this->activityLog->record('Deleted member ' . $email, 1, null);
	}

	public function editLevel(string $email, string $level, int $projectId): void
	{
		$this->validateProjectId($projectId);
		$this->validateMember($email, $level);
		$this->gateway->editLevel($email, $level, $projectId);
		$this->activityLog->record('Edit level ' . $level . ' member ' . $email, 1, null);
	}

	private function validateMember(string $email, string $level): void
	{
		$this->validateEmail($email);
		if (ProjectMemberLevel::tryFrom($level) === null) {
			throw new InvalidArgumentException('Project member level is invalid.');
		}
	}

	private function validateEmail(string $email): void
	{
		(new User())->set_email($email);
	}

	private function validateProjectId(int $projectId): void
	{
		(new Project())->set_id($projectId);
	}
}
