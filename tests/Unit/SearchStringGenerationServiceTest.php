<?php

declare(strict_types=1);

final class SearchStringGenerationServiceTest extends PHPUnit\Framework\TestCase
{
	public function testGenericGenerationSavesTheStringAndRecordsActivity(): void
	{
		$gateway = new class implements SearchStringGenerationGateway {
			public array $calls = array();
			public function getTerms(int $projectId): array { $this->calls[] = 'terms'; return array(); }
			public function getProjectDatabaseId(string $database, int $projectId): mixed { $this->calls[] = 'database'; return 3; }
			public function save(string $searchString, mixed $projectDatabaseId): void { $this->calls[] = 'save'; }
			public function saveGeneric(string $searchString, int $projectId): void { $this->calls[] = array('generic', $searchString, $projectId); }
		};
		$activities = array();
		$activity = new class($activities) implements ActivityLogWriter {
			public function __construct(private array &$activities) {}
			public function record(string $activity, int $module, ?int $projectId): void { $this->activities[] = array($activity, $module, $projectId); }
		};

		$result = (new SearchStringGenerationService($gateway, new SearchStringGenerator(), $activity))->generate('Generic', 42);

		self::assertSame('', $result);
		self::assertSame(array('terms', array('generic', '', 42)), $gateway->calls);
		self::assertSame(array(array('Generated search string Generic', 1, 42)), $activities);
	}

	public function testGenerationRejectsInvalidDatabaseBeforePersistence(): void
	{
		$called = false;
		$gateway = new class($called) implements SearchStringGenerationGateway {
			public function __construct(private bool &$called) {}
			public function getTerms(int $projectId): array { $this->called = true; return array(); }
			public function getProjectDatabaseId(string $database, int $projectId): mixed { $this->called = true; return 1; }
			public function save(string $searchString, mixed $projectDatabaseId): void { $this->called = true; }
			public function saveGeneric(string $searchString, int $projectId): void { $this->called = true; }
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new SearchStringGenerationService($gateway, new SearchStringGenerator(), $activity))->generate('', 42);
		} finally {
			self::assertFalse($called);
		}
	}
}
