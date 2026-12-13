<?php

declare(strict_types=1);

final class SelectionEvaluationServiceTest extends PHPUnit\Framework\TestCase
{
	public function testEvaluationPersistsSelectionAndResolvedStatus(): void
	{
		$calls = array();
		$criterion = new class {
			public function get_id(): string { return 'I1'; }
			public function get_pre_selected(): bool { return false; }
		};
		$gateway = new class($calls, $criterion) implements SelectionEvaluationGateway {
			public function __construct(private array &$calls, private object $criterion)
			{
			}

			public function selectCriteria(int|string $paperId, int|string $criteriaId, int|string $projectId): void
			{
				$this->calls[] = 'select';
			}

			public function deselectCriteria(int|string $paperId, int|string $criteriaId, int|string $projectId): void
			{
				$this->calls[] = 'deselect';
			}

			public function getCriteria(int|string $projectId, string $type): array
			{
				return $type === 'Inclusion' ? array($this->criterion) : array();
			}

			public function getEvaluationCriteria(int|string $paperId, int|string $projectId): array
			{
				return array('inclusion' => array($this->criterion), 'exclusion' => array());
			}

			public function getInclusionRule(int|string $projectId): string { return 'Any'; }
			public function getExclusionRule(int|string $projectId): string { return 'Any'; }

			public function editStatusSelection(int|string $paperId, int|string $status, int|string $projectId): void
			{
				$this->calls[] = array('status', $status);
			}
		};

		$result = (new SelectionEvaluationService($gateway, new SelectionStatusResolver()))
			->evaluate(10, 'I1', 7, true, 3);

		self::assertSame(array('select', array('status', 1)), $calls);
		self::assertSame(array('status' => 1, 'change' => true), $result);
	}

	public function testEvaluationRejectsInvalidStatusBeforePersistence(): void
	{
		$called = false;
		$gateway = new class($called) implements SelectionEvaluationGateway {
			public function __construct(private bool &$called)
			{
			}

			public function selectCriteria(int|string $paperId, int|string $criteriaId, int|string $projectId): void { $this->called = true; }
			public function deselectCriteria(int|string $paperId, int|string $criteriaId, int|string $projectId): void { $this->called = true; }
			public function getCriteria(int|string $projectId, string $type): array { return array(); }
			public function getEvaluationCriteria(int|string $paperId, int|string $projectId): array { return array('inclusion' => array(), 'exclusion' => array()); }
			public function getInclusionRule(int|string $projectId): string { return 'Any'; }
			public function getExclusionRule(int|string $projectId): string { return 'Any'; }
			public function editStatusSelection(int|string $paperId, int|string $status, int|string $projectId): void { $this->called = true; }
		};

		$this->expectException(InvalidArgumentException::class);

		try {
			(new SelectionEvaluationService($gateway, new SelectionStatusResolver()))
				->evaluate(10, 'I1', 7, true, 'invalid');
		} finally {
			self::assertFalse($called);
		}
	}
}
