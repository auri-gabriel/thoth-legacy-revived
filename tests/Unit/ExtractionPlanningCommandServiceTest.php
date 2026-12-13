<?php

declare(strict_types=1);

final class ExtractionPlanningCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testPlanningCommandsDelegateAndPreserveActivityMessages(): void
	{
		$gateway = new class implements ExtractionPlanningCommandGateway {
			public array $calls = array();
			public function addQuestion(mixed $id, mixed $description, mixed $type, int $projectId): void { $this->calls[] = 'addQuestion'; }
			public function addOption(mixed $questionId, mixed $description, int $projectId): void { $this->calls[] = 'addOption'; }
			public function deleteQuestion(mixed $id, int $projectId): void { $this->calls[] = 'deleteQuestion'; }
			public function deleteOption(mixed $questionId, mixed $description, int $projectId): void { $this->calls[] = 'deleteOption'; }
			public function editQuestion(mixed $id, mixed $description, mixed $type, mixed $oldId, mixed $oldType, int $projectId): void { $this->calls[] = 'editQuestion'; }
			public function editOption(mixed $questionId, mixed $option, mixed $oldOption, int $projectId): void { $this->calls[] = 'editOption'; }
		};
		$activities = array();
		$activity = new class($activities) implements ActivityLogWriter {
			public function __construct(private array &$activities) {}
			public function record(string $activity, int $module, ?int $projectId): void
			{
				$this->activities[] = array($activity, $module, $projectId);
			}
		};
		$service = new ExtractionPlanningCommandService($gateway, $activity);

		$service->addQuestion(1, 'Question', 'Text', 42);
		$service->editOption(7, 'New option', 'Old option', 42);

		self::assertSame(array('addQuestion', 'editOption'), $gateway->calls);
		self::assertSame(
			array(
				array('Added question extraction 1', 1, 42),
				array('Edited option to question extraction7', 1, 42),
			),
			$activities
		);
	}

	public function testAddQuestionRejectsUnsupportedTypeBeforePersistence(): void
	{
		$gateway = new class implements ExtractionPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $description, mixed $type, int $projectId): void { $this->called = true; }
			public function addOption(mixed $questionId, mixed $description, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function deleteOption(mixed $questionId, mixed $description, int $projectId): void {}
			public function editQuestion(mixed $id, mixed $description, mixed $type, mixed $oldId, mixed $oldType, int $projectId): void {}
			public function editOption(mixed $questionId, mixed $option, mixed $oldOption, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ExtractionPlanningCommandService($gateway, $activity))->addQuestion('Q1', 'Question', 'text', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testDeleteQuestionRejectsInvalidIdBeforePersistence(): void
	{
		$gateway = new class implements ExtractionPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $description, mixed $type, int $projectId): void {}
			public function addOption(mixed $questionId, mixed $description, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void { $this->called = true; }
			public function deleteOption(mixed $questionId, mixed $description, int $projectId): void {}
			public function editQuestion(mixed $id, mixed $description, mixed $type, mixed $oldId, mixed $oldType, int $projectId): void {}
			public function editOption(mixed $questionId, mixed $option, mixed $oldOption, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ExtractionPlanningCommandService($gateway, $activity))->deleteQuestion('   ', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testDeleteOptionRejectsBlankDescriptionBeforePersistence(): void
	{
		$gateway = new class implements ExtractionPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $description, mixed $type, int $projectId): void {}
			public function addOption(mixed $questionId, mixed $description, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function deleteOption(mixed $questionId, mixed $description, int $projectId): void { $this->called = true; }
			public function editQuestion(mixed $id, mixed $description, mixed $type, mixed $oldId, mixed $oldType, int $projectId): void {}
			public function editOption(mixed $questionId, mixed $option, mixed $oldOption, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ExtractionPlanningCommandService($gateway, $activity))->deleteOption(7, '   ', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testEditQuestionRejectsInvalidPreviousIdentityBeforePersistence(): void
	{
		$gateway = new class implements ExtractionPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $description, mixed $type, int $projectId): void {}
			public function addOption(mixed $questionId, mixed $description, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function deleteOption(mixed $questionId, mixed $description, int $projectId): void {}
			public function editQuestion(mixed $id, mixed $description, mixed $type, mixed $oldId, mixed $oldType, int $projectId): void { $this->called = true; }
			public function editOption(mixed $questionId, mixed $option, mixed $oldOption, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ExtractionPlanningCommandService($gateway, $activity))->editQuestion(1, 'Updated', 'Text', '   ', 'Text', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
