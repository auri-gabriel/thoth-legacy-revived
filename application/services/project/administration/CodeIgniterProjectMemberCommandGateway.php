<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectMemberCommandGateway.php';

final class CodeIgniterProjectMemberCommandGateway implements ProjectMemberCommandGateway
{
	public function __construct(private object $projectModel)
	{
	}

	public function addMember(string $email, string $level, int $projectId): string
	{
		return (string) $this->projectModel->add_member($email, $level, $projectId);
	}

	public function deleteMember(string $email, int $projectId): void
	{
		$this->projectModel->delete_member($email, $projectId);
	}

	public function editLevel(string $email, string $level, int $projectId): void
	{
		$this->projectModel->edit_level($email, $level, $projectId);
	}
}
