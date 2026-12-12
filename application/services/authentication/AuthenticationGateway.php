<?php

declare(strict_types=1);

require_once __DIR__ . '/../user/UserIdentity.php';

interface AuthenticationGateway
{
	public function login(string $email, string $password): ?UserIdentity;

	public function isEmailUnique(string $email): bool;

	public function createUser(string $email, string $password, string $name): UserIdentity;

	public function findByEmail(string $email): ?UserIdentity;

	public function storeResetToken(int $userId, string $token): void;

	public function isValidResetToken(string $token): bool;

	public function getUserIdByResetToken(string $token): ?int;

	public function updatePassword(int $userId, string $password): void;

	public function invalidateResetToken(string $token): void;
}
