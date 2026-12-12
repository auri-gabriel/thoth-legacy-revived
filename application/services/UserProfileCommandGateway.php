<?php

declare(strict_types=1);

interface UserProfileCommandGateway
{
	public function isEmailUnique(string $email): bool;

	public function update(string $email, array $data): bool;
}
