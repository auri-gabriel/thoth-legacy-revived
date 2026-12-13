<?php

declare(strict_types=1);

interface UserProfileCommandGateway
{
	public function isEmailUnique(string $email): bool;

	/** @param array<string, mixed> $data */
	public function update(string $email, array $data): bool;
}
