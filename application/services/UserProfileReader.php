<?php

declare(strict_types=1);

interface UserProfileReader
{
	/** @return array<string, mixed>|null */
	public function getProfile(string $email): ?array;
}
