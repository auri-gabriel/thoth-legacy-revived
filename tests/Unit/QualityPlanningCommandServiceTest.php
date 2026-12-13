<?php

declare(strict_types=1);

final class QualityPlanningCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testPlanningCommandsDelegateAndRecordLegacyActivities(): void
	{
		$gateway = new class implements QualityPlanningCommandGateway {
			public array $calls = array();

			public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void { $this->calls[] = 'addQuestion'; }
			public function deleteQuestion(mixed $id, int $projectId): void { $this->calls[] = 'deleteQuestion'; }
			public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void { $this->calls[] = 'addScore'; }
			public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void { $this->calls[] = 'editMinimumQuestionScore'; }
			public function deleteScore(mixed $score, mixed $questionId, int $projectId): void { $this->calls[] = 'deleteScore'; }
			public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void { $this->calls[] = 'editQuestion'; }
			public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void { $this->calls[] = 'editScore'; }
			public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void { $this->calls[] = 'addGeneralScore'; }
			public function deleteGeneralScore(mixed $description, int $projectId): void { $this->calls[] = 'deleteGeneralScore'; }
			public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void { $this->calls[] = 'editGeneralScore'; }
			public function editMinimumGeneralScore(mixed $score, int $projectId): void { $this->calls[] = 'editMinimumGeneralScore'; }
		};
		$activities = array();
		$activity = new class($activities) implements ActivityLogWriter {
			public function __construct(private array &$activities) {}
			public function record(string $activity, int $module, ?int $projectId): void
			{
				$this->activities[] = array($activity, $module, $projectId);
			}
		};
		$service = new QualityPlanningCommandService($gateway, $activity);

		$service->addQuestion(1, 'Question', 2, 42);
		$service->editScore('3', '2', 1, 'Description', 42, 7, 'User ');
		$service->editMinimumGeneralScore(80, 42);

		self::assertSame(array('addQuestion', 'editScore', 'editMinimumGeneralScore'), $gateway->calls);
		self::assertSame(
			array(
				array('Added the question quality 1', 1, 42),
				array('User Edited the score quality 3', 1, 42),
				array('Edited min general quality score to approved 80', 1, 42),
			),
			$activities
		);
	}

	public function testAddQuestionRejectsInvalidWeightBeforePersistence(): void
	{
		$gateway = new class implements QualityPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void { $this->called = true; }
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function deleteScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void {}
			public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void {}
			public function deleteGeneralScore(mixed $description, int $projectId): void {}
			public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void {}
			public function editMinimumGeneralScore(mixed $score, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new QualityPlanningCommandService($gateway, $activity))->addQuestion('QA1', 'Question', 0, 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testDeleteQuestionRejectsInvalidIdBeforePersistence(): void
	{
		$gateway = new class implements QualityPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void { $this->called = true; }
			public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function deleteScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void {}
			public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void {}
			public function deleteGeneralScore(mixed $description, int $projectId): void {}
			public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void {}
			public function editMinimumGeneralScore(mixed $score, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new QualityPlanningCommandService($gateway, $activity))->deleteQuestion('   ', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testDeleteScoreRejectsInvalidValuesBeforePersistence(): void
	{
		$gateway = new class implements QualityPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function deleteScore(mixed $score, mixed $questionId, int $projectId): void { $this->called = true; }
			public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void {}
			public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void {}
			public function deleteGeneralScore(mixed $description, int $projectId): void {}
			public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void {}
			public function editMinimumGeneralScore(mixed $score, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new QualityPlanningCommandService($gateway, $activity))->deleteScore('invalid', 7, 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testDeleteGeneralScoreRejectsBlankDescriptionBeforePersistence(): void
	{
		$gateway = new class implements QualityPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function deleteScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void {}
			public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void {}
			public function deleteGeneralScore(mixed $description, int $projectId): void { $this->called = true; }
			public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void {}
			public function editMinimumGeneralScore(mixed $score, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new QualityPlanningCommandService($gateway, $activity))->deleteGeneralScore('   ', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testEditMinimumQuestionScoreRejectsInvalidValuesBeforePersistence(): void
	{
		$gateway = new class implements QualityPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void { $this->called = true; }
			public function deleteScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void {}
			public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void {}
			public function deleteGeneralScore(mixed $description, int $projectId): void {}
			public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void {}
			public function editMinimumGeneralScore(mixed $score, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new QualityPlanningCommandService($gateway, $activity))->editMinimumQuestionScore('invalid', 7, 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testEditMinimumGeneralScoreRejectsInvalidValueBeforePersistence(): void
	{
		$gateway = new class implements QualityPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function deleteScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void {}
			public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void {}
			public function deleteGeneralScore(mixed $description, int $projectId): void {}
			public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void {}
			public function editMinimumGeneralScore(mixed $score, int $projectId): void { $this->called = true; }
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new QualityPlanningCommandService($gateway, $activity))->editMinimumGeneralScore('invalid', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testEditScoreRejectsInvalidPreviousValuesBeforePersistence(): void
	{
		$gateway = new class implements QualityPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function deleteScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void {}
			public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void { $this->called = true; }
			public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void {}
			public function deleteGeneralScore(mixed $description, int $projectId): void {}
			public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void {}
			public function editMinimumGeneralScore(mixed $score, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new QualityPlanningCommandService($gateway, $activity))->editScore('3', '   ', 1, 'Description', 42, 7, 'User ');
		} finally {
			self::assertFalse($gateway->called);
		}
	}

	public function testEditGeneralScoreRejectsInvalidPreviousDescriptionBeforePersistence(): void
	{
		$gateway = new class implements QualityPlanningCommandGateway {
			public bool $called = false;
			public function addQuestion(mixed $id, mixed $question, mixed $weight, int $projectId): void {}
			public function deleteQuestion(mixed $id, int $projectId): void {}
			public function addScore(mixed $scoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function editMinimumQuestionScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function deleteScore(mixed $score, mixed $questionId, int $projectId): void {}
			public function editQuestion(mixed $id, mixed $question, mixed $weight, mixed $oldId, int $projectId): void {}
			public function editScore(mixed $scoreRule, mixed $oldScoreRule, mixed $score, mixed $description, int $projectId, mixed $questionId): void {}
			public function addGeneralScore(mixed $start, mixed $end, mixed $description, int $projectId): void {}
			public function deleteGeneralScore(mixed $description, int $projectId): void {}
			public function editGeneralScore(mixed $description, mixed $start, mixed $end, mixed $oldDescription, int $projectId): void { $this->called = true; }
			public function editMinimumGeneralScore(mixed $score, int $projectId): void {}
		};
		$activity = new class implements ActivityLogWriter {
			public function record(string $activity, int $module, ?int $projectId): void {}
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new QualityPlanningCommandService($gateway, $activity))->editGeneralScore('New', 1, 2, '   ', 42);
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
