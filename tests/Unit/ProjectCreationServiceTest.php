<?php

declare(strict_types=1);

final class ProjectCreationServiceTest extends PHPUnit\Framework\TestCase
{
	public function testCreatePersistsProjectCopiesProtocolAndRecordsActivity(): void
	{
		$calls = array();
		$gateway = new class($calls) implements ProjectCreationGateway {
			public function __construct(private array &$calls)
			{
			}

			public function createProject(string $title, string $description, string $objectives, string $email): int
			{
				$this->calls[] = array('create', $title, $description, $objectives, $email);

				return 42;
			}
		};
		$protocol = new class($calls) implements ProjectProtocolCopier {
			public function __construct(private array &$calls)
			{
			}

			public function copy(int $sourceId, int $targetId): void
			{
				$this->calls[] = array('copy', $sourceId, $targetId);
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

		$projectId = (new ProjectCreationService($gateway, $protocol, $activity))->create(
			new CreateProjectInput('Title', 'Description', 'Objectives', 7),
			'owner@example.test'
		);

		self::assertSame(42, $projectId);
		self::assertSame(
			array(
				array('create', 'Title', 'Description', 'Objectives', 'owner@example.test'),
				array('copy', 7, 42),
				array('log', 'Created the project Title', 1, 42),
			),
			$calls
		);
	}

	public function testCreateDoesNotCopyProtocolWhenNoSourceWasSelected(): void
	{
		$protocolCalled = false;
		$gateway = new class implements ProjectCreationGateway {
			public function createProject(string $title, string $description, string $objectives, string $email): int
			{
				return 42;
			}
		};
		$protocol = new class($protocolCalled) implements ProjectProtocolCopier {
			public function __construct(private bool &$protocolCalled)
			{
			}

			public function copy(int $sourceId, int $targetId): void
			{
				$this->protocolCalled = true;
			}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void
			{
			}
		};

		(new ProjectCreationService($gateway, $protocol, $activity))->create(
			new CreateProjectInput('Title', 'Description', 'Objectives'),
			'owner@example.test'
		);

		self::assertFalse($protocolCalled);
	}
}
