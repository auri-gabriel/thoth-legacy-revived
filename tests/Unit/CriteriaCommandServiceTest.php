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

		$service->editExclusionRule('rule', 42);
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
}
