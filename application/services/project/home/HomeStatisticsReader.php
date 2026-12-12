<?php

declare(strict_types=1);

interface HomeStatisticsReader
{
	/** @return array{project_count: int, user_count: int} */
	public function getStatistics(): array;
}
