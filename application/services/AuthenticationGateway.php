<?php

declare(strict_types=1);

interface AuthenticationGateway
{
	public function login(string $email, string $password): ?object;

	public function isEmailUnique(string $email): bool;

	public function createUser(string $email, string $password, string $name): object;

	public function findByEmail(string $email): ?object;

	public function storeResetToken(int $userId, string $token): void;

	public function isValidResetToken(string $token): bool;

	public function getUserIdByResetToken(string $token): ?int;

	public function updatePassword(int $userId, string $password): void;

	public function invalidateResetToken(string $token): void;
}
