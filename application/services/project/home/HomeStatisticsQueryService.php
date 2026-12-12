<?php

declare(strict_types=1);

require_once __DIR__ . '/HomeStatisticsReader.php';

final class HomeStatisticsQueryService
{
	public function __construct(private HomeStatisticsReader $reader)
	{
	}

	/** @return array{project_count: int, user_count: int} */
	public function get(): array
	{
		return $this->reader->getStatistics();
	}
}
