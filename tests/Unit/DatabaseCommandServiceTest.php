<?php

declare(strict_types=1);

final class DatabaseCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testDatabaseCommandsDelegateAndReturnGeneratedLink(): void
	{
		$gateway = new class implements DatabaseCommandGateway {
			public array $calls = array();
			public function addDatabase(mixed $database, int $projectId): string { $this->calls[] = 'add'; return 'link'; }
			public function deleteDatabase(mixed $database, int $projectId): void { $this->calls[] = 'delete'; }
			public function createDatabase(mixed $database, mixed $link, int $projectId): void { $this->calls[] = 'create'; }
		};
		$activities = array();
		$activity = new class($activities) implements ActivityLogWriter {
			public function __construct(private array &$activities) {}
			public function record(string $activity, int $module, ?int $projectId): void { $this->activities[] = array($activity, $module, $projectId); }
		};
		$service = new DatabaseCommandService($gateway, $activity);

		self::assertSame('link', $service->addDatabase('PubMed', 42));
		$service->deleteDatabase('PubMed', 42);
		$service->createDatabase('Scopus', 'url', 42);

		self::assertSame(array('add', 'delete', 'create'), $gateway->calls);
		self::assertSame(
			array(
				array('Added the database PubMed', 1, 42),
				array('Deleted the database PubMed', 1, 42),
				array('Added the database Scopus', 1, 42),
			),
			$activities
		);
	}

	public function testCreateDatabaseRejectsBlankLinkBeforePersistence(): void
	{
		$gateway = new class implements DatabaseCommandGateway {
			public bool $called = false;
			public function addDatabase(mixed $database, int $projectId): string { return ''; }
			public function deleteDatabase(mixed $database, int $projectId): void {}
			public function createDatabase(mixed $database, mixed $link, int $projectId): void { $this->called = true; }
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new DatabaseCommandService($gateway, $activity))->createDatabase('Scopus', '   ', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
