<?php

declare(strict_types=1);

interface UserDashboardReader
{
	/** @return array{projects: array, recent_activity: array} */
	public function getDashboard(string $email): array;
}
