<?php

declare(strict_types=1);

require_once __DIR__ . '/UserDashboardReader.php';

final class UserDashboardQueryService
{
	public function __construct(private UserDashboardReader $reader)
	{
	}

	/** @return array{projects: array, recent_activity: array} */
	public function get(string $email): array
	{
		return $this->reader->getDashboard($email);
	}
}
