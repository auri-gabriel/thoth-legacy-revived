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
}
