<?php

declare(strict_types=1);

final class QualityEvaluationServiceTest extends PHPUnit\Framework\TestCase
{
	public function testMemberEvaluationCoordinatesSelectionCalculationAndStatus(): void
	{
		$calls = array();
		$gateway = new class($calls) implements QualityEvaluationGateway {
			public function __construct(private array &$calls)
			{
			}

			public function selectScore(int|string $paperId, int|string $questionId, int|string $score, int|string $projectId): void
			{
				$this->calls[] = 'select';
			}

			public function calculateMemberScore(int|string $paperId, int|string $projectId): array
			{
				$this->calls[] = 'calculate';

				return array('s' => 8, 'change' => true);
			}

			public function checkStatus(int|string $paperId, int|string $projectId): void
			{
				$this->calls[] = 'check';
			}

			public function selectConflictScore(int|string $paperId, int|string $questionId, int|string $score, int|string $projectId): void
			{
			}

			public function calculateConflictScore(int|string $paperId, int|string $projectId): array
			{
				return array();
			}
		};

		self::assertSame(
			array('s' => 8, 'change' => true),
			(new QualityEvaluationService($gateway))->evaluateMember(1, 2, 3, 4)
		);
		self::assertSame(array('select', 'calculate', 'check'), $calls);
	}

	public function testConflictEvaluationDoesNotRunMemberStatusCheck(): void
	{
		$calls = array();
		$gateway = new class($calls) implements QualityEvaluationGateway {
			public function __construct(private array &$calls)
			{
			}

			public function selectScore(int|string $paperId, int|string $questionId, int|string $score, int|string $projectId): void
			{
			}

			public function calculateMemberScore(int|string $paperId, int|string $projectId): array
			{
				return array();
			}

			public function checkStatus(int|string $paperId, int|string $projectId): void
			{
				$this->calls[] = 'check';
			}

			public function selectConflictScore(int|string $paperId, int|string $questionId, int|string $score, int|string $projectId): void
			{
				$this->calls[] = 'select-conflict';
			}

			public function calculateConflictScore(int|string $paperId, int|string $projectId): array
			{
				$this->calls[] = 'calculate-conflict';

				return array('s' => 7);
			}
		};

		self::assertSame(
			array('s' => 7),
			(new QualityEvaluationService($gateway))->evaluateConflict(1, 2, 3, 4)
		);
		self::assertSame(array('select-conflict', 'calculate-conflict'), $calls);
	}

	public function testEvaluationRejectsInvalidScoreBeforePersistence(): void
	{
		$gateway = new class implements QualityEvaluationGateway {
			public bool $called = false;
			public function selectScore(int|string $paperId, int|string $questionId, int|string $score, int|string $projectId): void { $this->called = true; }
			public function calculateMemberScore(int|string $paperId, int|string $projectId): array { return array(); }
			public function checkStatus(int|string $paperId, int|string $projectId): void {}
			public function selectConflictScore(int|string $paperId, int|string $questionId, int|string $score, int|string $projectId): void {}
			public function calculateConflictScore(int|string $paperId, int|string $projectId): array { return array(); }
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new QualityEvaluationService($gateway))->evaluateMember(1, 2, 'invalid', 4);
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
