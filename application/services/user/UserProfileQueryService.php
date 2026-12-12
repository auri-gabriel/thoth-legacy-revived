<?php

declare(strict_types=1);

require_once __DIR__ . '/UserProfileReader.php';

final class UserProfileQueryService
{
	public function __construct(private UserProfileReader $reader)
	{
	}

	/** @return array<string, mixed>|null */
	public function get(string $email): ?array
	{
		return $this->reader->getProfile($email);
	}
}
