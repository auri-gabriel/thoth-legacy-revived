<?php

declare(strict_types=1);

interface UserDashboardReader
{
	/** @return array{projects: array<int, mixed>, recent_activity: array<int, mixed>} */
	public function getDashboard(string $email): array;
}
