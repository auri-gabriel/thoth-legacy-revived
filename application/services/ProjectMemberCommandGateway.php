<?php

declare(strict_types=1);

interface ProjectMemberCommandGateway
{
	public function addMember(string $email, string $level, int $projectId): string;

	public function deleteMember(string $email, int $projectId): void;

	public function editLevel(string $email, string $level, int $projectId): void;
}
