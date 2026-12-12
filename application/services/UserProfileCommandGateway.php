<?php

declare(strict_types=1);

interface UserProfileCommandGateway
{
	public function update(string $email, array $data): bool;
}
