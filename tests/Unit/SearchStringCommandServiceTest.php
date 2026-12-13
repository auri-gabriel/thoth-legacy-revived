<?php

declare(strict_types=1);

final class SearchStringCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testSearchStringCommandsDelegateAndPreserveLegacyMessages(): void
	{
		$gateway = new class implements SearchStringCommandGateway {
			public array $calls = array();
			public function addTerm(mixed $term, int $projectId): void { $this->calls[] = 'addTerm'; }
			public function deleteTerm(mixed $term, int $projectId): void { $this->calls[] = 'deleteTerm'; }
			public function editTerm(mixed $current, mixed $old, int $projectId): void { $this->calls[] = 'editTerm'; }
			public function addSynonym(mixed $synonym, mixed $term, int $projectId): void { $this->calls[] = 'addSynonym'; }
			public function deleteSynonym(mixed $synonym, mixed $term, int $projectId): void { $this->calls[] = 'deleteSynonym'; }
			public function editSynonym(mixed $current, mixed $old, mixed $term, int $projectId): void { $this->calls[] = 'editSynonym'; }
			public function editSearchStrategy(mixed $strategy, int $projectId): void { $this->calls[] = 'editSearchStrategy'; }
		};
		$activities = array();
		$activity = new class($activities) implements ActivityLogWriter {
			public function __construct(private array &$activities) {}
			public function record(string $activity, int $module, ?int $projectId): void { $this->activities[] = array($activity, $module, $projectId); }
		};
		$service = new SearchStringCommandService($gateway, $activity);

		$service->addTerm('diabetes', 42);
		$service->editSynonym('new', 'old', 'diabetes', 42);
		$service->editSearchStrategy('strategy', 42);

		self::assertSame(array('addTerm', 'editSynonym', 'editSearchStrategy'), $gateway->calls);
		self::assertSame(
			array(
				array('Added the termdiabetes', 1, 42),
				array('Edited the synonym old for new', 1, 42),
				array('Edited search strategy', 1, 42),
			),
			$activities
		);
	}

	public function testAddTermRejectsBlankDescriptionBeforePersistence(): void
	{
		$gateway = new class implements SearchStringCommandGateway {
			public bool $called = false;
			public function addTerm(mixed $term, int $projectId): void { $this->called = true; }
			public function deleteTerm(mixed $term, int $projectId): void {}
			public function editTerm(mixed $current, mixed $old, int $projectId): void {}
			public function addSynonym(mixed $synonym, mixed $term, int $projectId): void {}
			public function deleteSynonym(mixed $synonym, mixed $term, int $projectId): void {}
			public function editSynonym(mixed $current, mixed $old, mixed $term, int $projectId): void {}
			public function editSearchStrategy(mixed $strategy, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new SearchStringCommandService($gateway, $activity))->addTerm('   ', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testEditSearchStrategyRejectsNonStringBeforePersistence(): void
	{
		$gateway = new class implements SearchStringCommandGateway {
			public bool $called = false;
			public function addTerm(mixed $term, int $projectId): void {}
			public function deleteTerm(mixed $term, int $projectId): void {}
			public function editTerm(mixed $current, mixed $old, int $projectId): void {}
			public function addSynonym(mixed $synonym, mixed $term, int $projectId): void {}
			public function deleteSynonym(mixed $synonym, mixed $term, int $projectId): void {}
			public function editSynonym(mixed $current, mixed $old, mixed $term, int $projectId): void {}
			public function editSearchStrategy(mixed $strategy, int $projectId): void { $this->called = true; }
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new SearchStringCommandService($gateway, $activity))->editSearchStrategy(array('invalid'), 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
