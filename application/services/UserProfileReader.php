<?php

declare(strict_types=1);

interface UserProfileReader
{
	public function getProfile(string $email): ?array;
}
