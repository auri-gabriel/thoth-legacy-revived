<?php

declare(strict_types=1);

final class CriteriaCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testCriteriaCommandsDelegateAndPreserveSelectionActivity(): void
	{
		$gateway = new class implements CriteriaCommandGateway {
			public array $calls = array();
			public function editExclusionRule(mixed $rule, int $projectId): void { $this->calls[] = 'exclusion'; }
			public function editInclusionRule(mixed $rule, int $projectId): void { $this->calls[] = 'inclusion'; }
			public function addCriteria(mixed $id, mixed $description, int $projectId, mixed $type): void { $this->calls[] = 'add'; }
			public function updatePreSelection(mixed $id, mixed $preSelected, int $projectId): void { $this->calls[] = 'selection'; }
			public function deleteCriteria(mixed $id, int $projectId): void { $this->calls[] = 'delete'; }
			public function editCriteria(mixed $oldId, mixed $newId, mixed $description, mixed $preSelected, int $projectId, mixed $newType): void { $this->calls[] = 'edit'; }
		};
		$activities = array();
		$activity = new class($activities) implements ActivityLogWriter {
			public function __construct(private array &$activities) {}
			public function record(string $activity, int $module, ?int $projectId): void
			{
				$this->activities[] = array($activity, $module, $projectId);
			}
		};
		$service = new CriteriaCommandService($gateway, $activity);

		$service->editExclusionRule(SelectionRule::ALL, 42);
		$service->updatePreSelection(1, true, 42, 'User ');
		$service->updatePreSelection(2, false, 42, 'User ');

		self::assertSame(array('exclusion', 'selection', 'selection'), $gateway->calls);
		self::assertSame(
			array(
				array('Edited exclusion rule', 1, 42),
				array('Selected criteria 1', 1, 42),
				array('User  deselected criteria 2', 1, 42),
			),
			$activities
		);
	}

	public function testAddCriteriaRejectsInvalidTypeBeforePersistence(): void
	{
		$gateway = new class implements CriteriaCommandGateway {
			public bool $called = false;
			public function editExclusionRule(mixed $rule, int $projectId): void {}
			public function editInclusionRule(mixed $rule, int $projectId): void {}
			public function addCriteria(mixed $id, mixed $description, int $projectId, mixed $type): void { $this->called = true; }
			public function updatePreSelection(mixed $id, mixed $preSelected, int $projectId): void {}
			public function deleteCriteria(mixed $id, int $projectId): void {}
			public function editCriteria(mixed $oldId, mixed $newId, mixed $description, mixed $preSelected, int $projectId, mixed $newType): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new CriteriaCommandService($gateway, $activity))->addCriteria('IC1', 'Criterion', 42, 'Unknown');
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testEditRuleRejectsUnsupportedRuleBeforePersistence(): void
	{
		$gateway = new class implements CriteriaCommandGateway {
			public bool $called = false;
			public function editExclusionRule(mixed $rule, int $projectId): void { $this->called = true; }
			public function editInclusionRule(mixed $rule, int $projectId): void {}
			public function addCriteria(mixed $id, mixed $description, int $projectId, mixed $type): void {}
			public function updatePreSelection(mixed $id, mixed $preSelected, int $projectId): void {}
			public function deleteCriteria(mixed $id, int $projectId): void {}
			public function editCriteria(mixed $oldId, mixed $newId, mixed $description, mixed $preSelected, int $projectId, mixed $newType): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(SelectionDomainException::class);

		try {
			(new CriteriaCommandService($gateway, $activity))->editExclusionRule('Unsupported', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testStringFalsePreSelectionIsNormalizedBeforePersistenceAndActivity(): void
	{
		$gateway = new class implements CriteriaCommandGateway {
			public mixed $preSelected = null;
			public function editExclusionRule(mixed $rule, int $projectId): void {}
			public function editInclusionRule(mixed $rule, int $projectId): void {}
			public function addCriteria(mixed $id, mixed $description, int $projectId, mixed $type): void {}
			public function updatePreSelection(mixed $id, mixed $preSelected, int $projectId): void { $this->preSelected = $preSelected; }
			public function deleteCriteria(mixed $id, int $projectId): void {}
			public function editCriteria(mixed $oldId, mixed $newId, mixed $description, mixed $preSelected, int $projectId, mixed $newType): void {}
		};
		$activities = array();
		$activity = new class($activities) implements ActivityLogWriter {
			public function __construct(private array &$activities) {}
			public function record(string $activity, int $module, ?int $projectId): void { $this->activities[] = $activity; }
		};

		(new CriteriaCommandService($gateway, $activity))->updatePreSelection(2, 'false', 42, 'User ');

		self::assertFalse($gateway->preSelected);
		self::assertSame(array('User  deselected criteria 2'), $activities);
	}
}
