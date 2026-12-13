<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthenticationGateway.php';

final class AuthenticationService
{
	public function __construct(private AuthenticationGateway $gateway)
	{
	}

	public function login(string $email, string $password): ?UserIdentity
	{
		return $this->gateway->login($email, $password);
	}

	public function isEmailUnique(string $email): bool
	{
		return $this->gateway->isEmailUnique($email);
	}

	public function createUser(string $email, string $password, string $name): UserIdentity
	{
		return $this->gateway->createUser($email, $password, $name);
	}

	public function findByEmail(string $email): ?UserIdentity
	{
		return $this->gateway->findByEmail($email);
	}

	public function storeResetToken(int $userId, string $token): void
	{
		$this->gateway->storeResetToken($userId, $token);
	}

	public function isValidResetToken(string $token): bool
	{
		return $this->gateway->isValidResetToken($token);
	}

	public function getUserIdByResetToken(string $token): ?int
	{
		return $this->gateway->getUserIdByResetToken($token);
	}

	public function updatePassword(int $userId, string $password): void
	{
		$this->gateway->updatePassword($userId, $password);
	}

	public function invalidateResetToken(string $token): void
	{
		$this->gateway->invalidateResetToken($token);
	}
}
