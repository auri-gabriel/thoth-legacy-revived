<?php

declare(strict_types=1);

final class ProjectMemberCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testMemberCommandsDelegateAndPreserveActivityLogs(): void
	{
		$calls = array();
		$gateway = new class($calls) implements ProjectMemberCommandGateway {
			public function __construct(private array &$calls) {}
			public function addMember(string $email, string $level, int $projectId): string
			{
				$this->calls[] = array('add', $email, $level, $projectId);

				return 'Member Name';
			}
			public function deleteMember(string $email, int $projectId): void
			{
				$this->calls[] = array('delete', $email, $projectId);
			}
			public function editLevel(string $email, string $level, int $projectId): void
			{
				$this->calls[] = array('edit', $email, $level, $projectId);
			}
		};
		$activity = new class($calls) implements ActivityLogWriter {
			public function __construct(private array &$calls) {}
			public function record(string $activity, int $module, ?int $projectId): void
			{
				$this->calls[] = array('log', $activity, $module, $projectId);
			}
		};
		$service = new ProjectMemberCommandService($gateway, $activity);

		self::assertSame('Member Name', $service->addMember('member@example.test', 'Reviewer', 42));
		$service->deleteMember('member@example.test', 42);
		$service->editLevel('member@example.test', 'Admin', 42);

		self::assertSame(
			array(
				array('add', 'member@example.test', 'Reviewer', 42),
				array('log', 'Added member member@example.test', 1, 42),
				array('delete', 'member@example.test', 42),
				array('log', 'Deleted member member@example.test', 1, null),
				array('edit', 'member@example.test', 'Admin', 42),
				array('log', 'Edit level Admin member member@example.test', 1, null),
			),
			$calls
		);
	}
}
