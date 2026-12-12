<?php

declare(strict_types=1);

require_once __DIR__ . '/UserProfileCommandGateway.php';

final class CodeIgniterUserProfileCommandGateway implements UserProfileCommandGateway
{
	public function __construct(private object $userModel)
	{
	}

	public function update(string $email, array $data): bool
	{
		return $this->userModel->update_user($email, $data);
	}
}
