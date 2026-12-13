<?php

declare(strict_types=1);

final class OverallCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testOverallCommandsDelegateAndPreserveActivityMessages(): void
	{
		$gateway = new class implements OverallCommandGateway {
			public array $calls = array();
			public function addDomain(mixed $domain, int $projectId): void { $this->calls[] = 'addDomain'; }
			public function deleteDomain(mixed $domain, int $projectId): void { $this->calls[] = 'deleteDomain'; }
			public function editDomain(mixed $current, mixed $old, int $projectId): void { $this->calls[] = 'editDomain'; }
			public function addLanguage(mixed $language, int $projectId): void { $this->calls[] = 'addLanguage'; }
			public function deleteLanguage(mixed $language, int $projectId): void { $this->calls[] = 'deleteLanguage'; }
			public function addStudyType(mixed $studyType, int $projectId): void { $this->calls[] = 'addStudyType'; }
			public function deleteStudyType(mixed $studyType, int $projectId): void { $this->calls[] = 'deleteStudyType'; }
			public function addKeywords(mixed $keywords, int $projectId): void { $this->calls[] = 'addKeywords'; }
			public function deleteKeywords(mixed $keywords, int $projectId): void { $this->calls[] = 'deleteKeywords'; }
			public function editKeywords(mixed $current, mixed $old, int $projectId): void { $this->calls[] = 'editKeywords'; }
			public function addDate(mixed $startDate, mixed $endDate, int $projectId): void { $this->calls[] = 'addDate'; }
		};
		$activities = array();
		$activity = new class($activities) implements ActivityLogWriter {
			public function __construct(private array &$activities) {}
			public function record(string $activity, int $module, ?int $projectId): void { $this->activities[] = array($activity, $module, $projectId); }
		};
		$service = new OverallCommandService($gateway, $activity);

		$service->addDomain('Medicine', 42);
		$service->editKeywords('new', 'old', 42);
		$service->addDate('2024-01-01', '2024-12-31', 42);

		self::assertSame(array('addDomain', 'editKeywords', 'addDate'), $gateway->calls);
		self::assertSame(
			array(
				array('Added the domain Medicine', 1, 42),
				array('Edited the keywords old for new', 1, 42),
				array('Added the start date 2024-01-01 and end date 2024-12-31', 1, 42),
			),
			$activities
		);
	}

	public function testAddDateRejectsAnInvalidRangeBeforePersistence(): void
	{
		$gateway = new class implements OverallCommandGateway {
			public bool $called = false;
			public function addDomain(mixed $domain, int $projectId): void {}
			public function deleteDomain(mixed $domain, int $projectId): void {}
			public function editDomain(mixed $current, mixed $old, int $projectId): void {}
			public function addLanguage(mixed $language, int $projectId): void {}
			public function deleteLanguage(mixed $language, int $projectId): void {}
			public function addStudyType(mixed $studyType, int $projectId): void {}
			public function deleteStudyType(mixed $studyType, int $projectId): void {}
			public function addKeywords(mixed $keywords, int $projectId): void {}
			public function deleteKeywords(mixed $keywords, int $projectId): void {}
			public function editKeywords(mixed $current, mixed $old, int $projectId): void {}
			public function addDate(mixed $startDate, mixed $endDate, int $projectId): void { $this->called = true; }
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new OverallCommandService($gateway, $activity))->addDate('2026-02-02', '2026-02-01', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testAddDomainRejectsBlankValueBeforePersistence(): void
	{
		$gateway = new class implements OverallCommandGateway {
			public bool $called = false;
			public function addDomain(mixed $domain, int $projectId): void { $this->called = true; }
			public function deleteDomain(mixed $domain, int $projectId): void {}
			public function editDomain(mixed $current, mixed $old, int $projectId): void {}
			public function addLanguage(mixed $language, int $projectId): void {}
			public function deleteLanguage(mixed $language, int $projectId): void {}
			public function addStudyType(mixed $studyType, int $projectId): void {}
			public function deleteStudyType(mixed $studyType, int $projectId): void {}
			public function addKeywords(mixed $keywords, int $projectId): void {}
			public function deleteKeywords(mixed $keywords, int $projectId): void {}
			public function editKeywords(mixed $current, mixed $old, int $projectId): void {}
			public function addDate(mixed $startDate, mixed $endDate, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new OverallCommandService($gateway, $activity))->addDomain('   ', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
