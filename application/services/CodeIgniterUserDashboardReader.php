<?php

declare(strict_types=1);

require_once __DIR__ . '/UserDashboardReader.php';

final class CodeIgniterUserDashboardReader implements UserDashboardReader
{
	public function __construct(private object $userModel)
	{
	}

	public function getDashboard(string $email): array
	{
		return array(
			'projects' => $this->userModel->get_projects($email),
			'recent_activity' => $this->userModel->get_recent_activities($email),
		);
	}
}
