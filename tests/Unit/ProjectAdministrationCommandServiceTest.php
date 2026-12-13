<?php

declare(strict_types=1);

final class ProjectAdministrationCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testEditProjectUpdatesTheGatewayAndRecordsActivity(): void
	{
		$calls = array();
		$gateway = new class($calls) implements ProjectAdministrationCommandGateway {
			public function __construct(private array &$calls)
			{
			}

			public function editProject(string $title, string $description, string $objectives, int $projectId): void
			{
				$this->calls[] = array('edit', $title, $description, $objectives, $projectId);
			}

			public function deleteProject(int $projectId): void
			{
			}
		};
		$activity = new class($calls) implements ActivityLogWriter {
			public function __construct(private array &$calls)
			{
			}

			public function record(string $activity, int $module, ?int $projectId): void
			{
				$this->calls[] = array('log', $activity, $module, $projectId);
			}
		};

		(new ProjectAdministrationCommandService($gateway, $activity))->editProject(
			'Title',
			'Description',
			'Objectives',
			42
		);

		self::assertSame(
			array(
				array('edit', 'Title', 'Description', 'Objectives', 42),
				array('log', 'Edited project', 1, 42),
			),
			$calls
		);
	}

	public function testDeleteProjectUpdatesTheGatewayAndRecordsActivityWithoutProjectId(): void
	{
		$calls = array();
		$gateway = new class($calls) implements ProjectAdministrationCommandGateway {
			public function __construct(private array &$calls)
			{
			}

			public function editProject(string $title, string $description, string $objectives, int $projectId): void
			{
			}

			public function deleteProject(int $projectId): void
			{
				$this->calls[] = array('delete', $projectId);
			}
		};
		$activity = new class($calls) implements ActivityLogWriter {
			public function __construct(private array &$calls)
			{
			}

			public function record(string $activity, int $module, ?int $projectId): void
			{
				$this->calls[] = array('log', $activity, $module, $projectId);
			}
		};

		(new ProjectAdministrationCommandService($gateway, $activity))->deleteProject(42);

		self::assertSame(
			array(
				array('delete', 42),
				array('log', 'Deleted project 42', 1, null),
			),
			$calls
		);
	}

	public function testEditProjectRejectsBlankMetadataBeforePersistence(): void
	{
		$gateway = new class implements ProjectAdministrationCommandGateway {
			public bool $called = false;
			public function editProject(string $title, string $description, string $objectives, int $projectId): void { $this->called = true; }
			public function deleteProject(int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ProjectAdministrationCommandService($gateway, $activity))->editProject('Title', '   ', 'Objectives', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testDeleteProjectRejectsInvalidIdentifierBeforePersistence(): void
	{
		$gateway = new class implements ProjectAdministrationCommandGateway {
			public bool $called = false;
			public function editProject(string $title, string $description, string $objectives, int $projectId): void {}
			public function deleteProject(int $projectId): void { $this->called = true; }
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ProjectAdministrationCommandService($gateway, $activity))->deleteProject(0);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testEditProjectRejectsInvalidIdentifierBeforePersistence(): void
	{
		$gateway = new class implements ProjectAdministrationCommandGateway {
			public bool $called = false;
			public function editProject(string $title, string $description, string $objectives, int $projectId): void { $this->called = true; }
			public function deleteProject(int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ProjectAdministrationCommandService($gateway, $activity))->editProject('Title', 'Description', 'Objectives', 0);
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
