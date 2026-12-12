<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticationGateway.php';
require_once __DIR__ . '/../user/CodeIgniterUserIdentity.php';

final class CodeIgniterAuthenticationGateway implements AuthenticationGateway
{
	public function __construct(private object $loginModel)
	{
	}

	public function login(string $email, string $password): ?UserIdentity
	{
		return $this->mapUser($this->loginModel->check_login($email, $password));
	}

	public function isEmailUnique(string $email): bool
	{
		return $this->loginModel->check_email_unique($email);
	}

	public function createUser(string $email, string $password, string $name): UserIdentity
	{
		return $this->mapUser($this->loginModel->new_user($email, $password, $name));
	}

	public function findByEmail(string $email): ?UserIdentity
	{
		return $this->mapUser($this->loginModel->find_by_email($email));
	}

	public function storeResetToken(int $userId, string $token): void
	{
		$this->loginModel->store_reset_token($userId, $token);
	}

	public function isValidResetToken(string $token): bool
	{
		return $this->loginModel->is_valid_token($token);
	}

	public function getUserIdByResetToken(string $token): ?int
	{
		$userId = $this->loginModel->get_user_id_by_token($token);

		return $userId === null ? null : (int) $userId;
	}

	public function updatePassword(int $userId, string $password): void
	{
		$this->loginModel->update_password($userId, $password);
	}

	public function invalidateResetToken(string $token): void
	{
		$this->loginModel->invalidate_token($token);
	}

	private function mapUser(?object $user): ?UserIdentity
	{
		return $user === null ? null : new CodeIgniterUserIdentity($user);
	}
}
