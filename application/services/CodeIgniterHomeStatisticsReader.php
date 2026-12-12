<?php

declare(strict_types=1);

require_once __DIR__ . '/HomeStatisticsReader.php';

final class CodeIgniterHomeStatisticsReader implements HomeStatisticsReader
{
	public function __construct(
		private object $projectModel,
		private object $userModel
	)
	{
	}

	public function getStatistics(): array
	{
		return array(
			'project_count' => $this->projectModel->get_total_projects(),
			'user_count' => $this->userModel->get_total_users(),
		);
	}
}
