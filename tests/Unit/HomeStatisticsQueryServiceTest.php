<?php

declare(strict_types=1);

final class HomeStatisticsQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testStatisticsQueryPreservesHomeViewDataContract(): void
	{
		$reader = new class implements HomeStatisticsReader {
			public function getStatistics(): array
			{
				return array('project_count' => 7, 'user_count' => 11);
			}
		};

		self::assertSame(
			array('project_count' => 7, 'user_count' => 11),
			(new HomeStatisticsQueryService($reader))->get()
		);
	}
}
