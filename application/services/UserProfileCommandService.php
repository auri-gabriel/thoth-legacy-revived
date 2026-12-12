<?php

declare(strict_types=1);

require_once __DIR__ . '/UserProfileCommandGateway.php';

final class UserProfileCommandService
{
	public function __construct(private UserProfileCommandGateway $gateway)
	{
	}

	public function isEmailUnique(string $email): bool
	{
		return $this->gateway->isEmailUnique($email);
	}

	/** @param array<string, mixed> $data */
	public function update(string $email, array $data): bool
	{
		return $this->gateway->update($email, $data);
	}
}
