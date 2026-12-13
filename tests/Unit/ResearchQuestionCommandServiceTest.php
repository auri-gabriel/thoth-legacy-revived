<?php

declare(strict_types=1);

final class ResearchQuestionCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testCommandsDelegateAndPreserveActivityMessages(): void
	{
		$gateway = new class implements ResearchQuestionCommandGateway {
			public array $calls = array();
			public function addQuestion(mixed $id, mixed $description, int $projectId): void { $this->calls[] = 'add'; }
			public function deleteQuestion(mixed $id, int $projectId): void { $this->calls[] = 'delete'; }
			public function editQuestion(mixed $currentId, mixed $question, mixed $oldId, int $projectId): void { $this->calls[] = 'edit'; }
		};
		$activities = array();
		$activity = new class($activities) implements ActivityLogWriter {
			public function __construct(private array &$activities) {}
			public function record(string $activity, int $module, ?int $projectId): void
			{
				$this->activities[] = array($activity, $module, $projectId);
			}
		};
		$service = new ResearchQuestionCommandService($gateway, $activity);

		$service->addQuestion(1, 'Question', 42);
		$service->deleteQuestion(2, 42);
		$service->editQuestion(3, 'Updated', 2, 42, 'User ');

		self::assertSame(array('add', 'delete', 'edit'), $gateway->calls);
		self::assertSame(
			array(
				array('Added the research question 1', 1, 42),
				array('Deleted the research question 2', 1, 42),
				array('User Edited the research_question 3', 1, 42),
			),
			$activities
		);
	}

	public function testAddQuestionRejectsBlankDescriptionBeforePersistence(): void
	{
		$gateway = new class implements ResearchQuestionCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $description, int $projectId): void { $this->called = true; }
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function editQuestion(mixed $currentId, mixed $question, mixed $oldId, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ResearchQuestionCommandService($gateway, $activity))->addQuestion('RQ1', '   ', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testDeleteQuestionRejectsInvalidIdBeforePersistence(): void
	{
		$gateway = new class implements ResearchQuestionCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $description, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void { $this->called = true; }
			public function editQuestion(mixed $currentId, mixed $question, mixed $oldId, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ResearchQuestionCommandService($gateway, $activity))->deleteQuestion('   ', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testEditQuestionRejectsInvalidPreviousIdBeforePersistence(): void
	{
		$gateway = new class implements ResearchQuestionCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $description, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function editQuestion(mixed $currentId, mixed $question, mixed $oldId, int $projectId): void { $this->called = true; }
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new ResearchQuestionCommandService($gateway, $activity))->editQuestion(3, 'Updated', '   ', 42, 'User ');
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
