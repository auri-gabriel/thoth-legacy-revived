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

		self::assertSame('Member Name', $service->addMember('member@example.test', 'Researcher', 42));
		$service->deleteMember('member@example.test', 42);
		$service->editLevel('member@example.test', 'Administrator', 42);

		self::assertSame(
			array(
				array('add', 'member@example.test', 'Researcher', 42),
				array('log', 'Added member member@example.test', 1, 42),
				array('delete', 'member@example.test', 42),
				array('log', 'Deleted member member@example.test', 1, null),
				array('edit', 'member@example.test', 'Administrator', 42),
				array('log', 'Edit level Administrator member member@example.test', 1, null),
			),
			$calls
		);
	}

	public function testAddMemberRejectsUnsupportedLevelBeforePersistence(): void
	{
		$gateway = new class implements ProjectMemberCommandGateway {
			public bool $called = false;
			public function addMember(string $email, string $level, int $projectId): string { $this->called = true; return ''; }
			public function deleteMember(string $email, int $projectId): void {}
			public function editLevel(string $email, string $level, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ProjectMemberCommandService($gateway, $activity))->addMember('member@example.test', 'Reviewer', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testDeleteMemberRejectsBlankEmailBeforePersistence(): void
	{
		$gateway = new class implements ProjectMemberCommandGateway {
			public bool $called = false;
			public function addMember(string $email, string $level, int $projectId): string { return ''; }
			public function deleteMember(string $email, int $projectId): void { $this->called = true; }
			public function editLevel(string $email, string $level, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ProjectMemberCommandService($gateway, $activity))->deleteMember('   ', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testAddMemberRejectsInvalidProjectIdentifierBeforePersistence(): void
	{
		$gateway = new class implements ProjectMemberCommandGateway {
			public bool $called = false;
			public function addMember(string $email, string $level, int $projectId): string { $this->called = true; return ''; }
			public function deleteMember(string $email, int $projectId): void {}
			public function editLevel(string $email, string $level, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ProjectMemberCommandService($gateway, $activity))->addMember('member@example.test', 'Researcher', 0);
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
