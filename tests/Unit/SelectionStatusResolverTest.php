<?php

declare(strict_types=1);

final class SelectionStatusResolverTest extends PHPUnit\Framework\TestCase
{
	private function criterion(string $id, bool $preSelected): object
	{
		return new class($id, $preSelected) {
			public function __construct(private string $id, private bool $preSelected)
			{
			}

			public function get_id(): string
			{
				return $this->id;
			}

			public function get_pre_selected(): bool
			{
				return $this->preSelected;
			}
		};
	}

	private function resolve(
		array $inclusion,
		array $exclusion,
		array $evaluatedInclusion,
		array $evaluatedExclusion,
		string $inclusionRule,
		string $exclusionRule,
		int|string $oldStatus
	): array {
		return (new SelectionStatusResolver())->resolve(
			$inclusion,
			$exclusion,
			array('inclusion' => $evaluatedInclusion, 'exclusion' => $evaluatedExclusion),
			$inclusionRule,
			$exclusionRule,
			$oldStatus
		);
	}

	public function testAllRuleAcceptsWhenEveryCriterionWasEvaluated(): void
	{
		$first = $this->criterion('I1', false);
		$second = $this->criterion('I2', false);

		self::assertSame(
			array('status' => SelectionStatusResolver::ACCEPTED, 'change' => true),
			$this->resolve(array($first, $second), array(), array($first, $second), array(), 'All', 'Any', 3)
		);
	}

	public function testAtLeastRuleRequiresOnlyPreSelectedCriteria(): void
	{
		$required = $this->criterion('I1', true);
		$optional = $this->criterion('I2', false);

		self::assertSame(
			array('status' => SelectionStatusResolver::ACCEPTED, 'change' => true),
			$this->resolve(array($required, $optional), array(), array($required), array(), 'At Least', 'Any', 3)
		);
	}

	public function testAnyRuleAcceptsWhenAtLeastOneCriterionWasEvaluated(): void
	{
		$criterion = $this->criterion('I1', false);

		self::assertSame(
			array('status' => SelectionStatusResolver::ACCEPTED, 'change' => true),
			$this->resolve(array($criterion), array(), array($criterion), array(), 'Any', 'Any', 3)
		);
	}

	public function testExclusionMatchTakesPrecedenceOverInclusionMatch(): void
	{
		$inclusion = $this->criterion('I1', false);
		$exclusion = $this->criterion('E1', false);

		self::assertSame(
			array('status' => SelectionStatusResolver::REJECTED, 'change' => true),
			$this->resolve(array($inclusion), array($exclusion), array($inclusion), array($exclusion), 'Any', 'Any', 3)
		);
	}

	public function testDuplicateAndRemovedStatusesArePreserved(): void
	{
		self::assertSame(
			array('status' => '4', 'change' => false),
			$this->resolve(array(), array(), array(), array(), 'All', 'All', '4')
		);
		self::assertSame(
			array('status' => 5, 'change' => false),
			$this->resolve(array(), array(), array(), array(), 'All', 'All', 5)
		);
	}
}
