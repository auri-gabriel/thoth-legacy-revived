<?php

declare(strict_types=1);

final class UserDashboardQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testDashboardQueryPreservesViewDataContract(): void
	{
		$dashboard = array(
			'projects' => array('project'),
			'recent_activity' => array('activity'),
		);
		$reader = new class($dashboard) implements UserDashboardReader {
			public function __construct(private array $dashboard)
			{
			}

			public function getDashboard(string $email): array
			{
				return $this->dashboard;
			}
		};

		self::assertSame(
			$dashboard,
			(new UserDashboardQueryService($reader))->get('user@example.test')
		);
	}
}
