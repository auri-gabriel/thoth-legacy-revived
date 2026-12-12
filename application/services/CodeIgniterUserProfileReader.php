<?php

declare(strict_types=1);

require_once __DIR__ . '/UserProfileReader.php';

final class CodeIgniterUserProfileReader implements UserProfileReader
{
	public function __construct(private object $userModel)
	{
	}

	public function getProfile(string $email): ?array
	{
		return $this->userModel->get_user_by_email($email);
	}
}
