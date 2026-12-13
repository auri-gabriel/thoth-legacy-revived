<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SelectionStatusPolicyTest extends TestCase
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

	public function testProtectedStatusesRemainUnchanged(): void
	{
		$policy = new SelectionStatusPolicy();

		foreach (array(SelectionStatus::DUPLICATE, SelectionStatus::REMOVED) as $value) {
			$current = SelectionStatus::fromPersisted($value);
			$result = $policy->evaluate(
				array(),
				array(),
				array('inclusion' => array(), 'exclusion' => array()),
				SelectionRule::fromName(SelectionRule::ALL),
				SelectionRule::fromName(SelectionRule::ALL),
				$current
			);

			self::assertTrue($result->status()->equals($current));
			self::assertFalse($result->changed());
		}
	}

	public function testExclusionMatchTakesPrecedenceOverInclusionMatch(): void
	{
		$inclusion = $this->criterion('I1', false);
		$exclusion = $this->criterion('E1', false);
		$result = (new SelectionStatusPolicy())->evaluate(
			array($inclusion),
			array($exclusion),
			array('inclusion' => array($inclusion), 'exclusion' => array($exclusion)),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionStatus::fromPersisted(SelectionStatus::UNCLASSIFIED)
		);

		self::assertSame(SelectionStatus::REJECTED, $result->status()->value());
		self::assertTrue($result->changed());
	}

	public function testAllRuleRequiresEveryCriterion(): void
	{
		$first = $this->criterion('I1', false);
		$second = $this->criterion('I2', false);
		$result = (new SelectionStatusPolicy())->evaluate(
			array($first, $second),
			array(),
			array('inclusion' => array($first), 'exclusion' => array()),
			SelectionRule::fromName(SelectionRule::ALL),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionStatus::fromPersisted(SelectionStatus::UNCLASSIFIED)
		);

		self::assertSame(SelectionStatus::UNCLASSIFIED, $result->status()->value());
	}

	public function testAllRuleRejectsAnUnknownEvaluatedCriterionWithMatchingCount(): void
	{
		$first = $this->criterion('I1', false);
		$unknown = $this->criterion('I9', false);
		$result = (new SelectionStatusPolicy())->evaluate(
			array($first),
			array(),
			array('inclusion' => array($unknown), 'exclusion' => array()),
			SelectionRule::fromName(SelectionRule::ALL),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionStatus::fromPersisted(SelectionStatus::UNCLASSIFIED)
		);

		self::assertSame(SelectionStatus::UNCLASSIFIED, $result->status()->value());
	}

	public function testAtLeastRuleRequiresPreSelectedCriteria(): void
	{
		$required = $this->criterion('I1', true);
		$optional = $this->criterion('I2', false);
		$result = (new SelectionStatusPolicy())->evaluate(
			array($required, $optional),
			array(),
			array('inclusion' => array($required), 'exclusion' => array()),
			SelectionRule::fromName(SelectionRule::AT_LEAST),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionStatus::fromPersisted(SelectionStatus::UNCLASSIFIED)
		);

		self::assertSame(SelectionStatus::ACCEPTED, $result->status()->value());
	}

	public function testAnyRuleRequiresOneEvaluatedCriterion(): void
	{
		$criterion = $this->criterion('I1', false);
		$result = (new SelectionStatusPolicy())->evaluate(
			array($criterion),
			array(),
			array('inclusion' => array($criterion), 'exclusion' => array()),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionStatus::fromPersisted(SelectionStatus::UNCLASSIFIED)
		);

		self::assertSame(SelectionStatus::ACCEPTED, $result->status()->value());
	}

	public function testAnyRuleIgnoresAnUnknownEvaluatedCriterion(): void
	{
		$criterion = $this->criterion('I1', false);
		$unknown = $this->criterion('I9', false);
		$result = (new SelectionStatusPolicy())->evaluate(
			array($criterion),
			array(),
			array('inclusion' => array($unknown), 'exclusion' => array()),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionStatus::fromPersisted(SelectionStatus::UNCLASSIFIED)
		);

		self::assertSame(SelectionStatus::UNCLASSIFIED, $result->status()->value());
	}

	public function testUnmatchedCriteriaResolveToUnclassified(): void
	{
		$result = (new SelectionStatusPolicy())->evaluate(
			array(),
			array(),
			array('inclusion' => array(), 'exclusion' => array()),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionStatus::fromPersisted(SelectionStatus::ACCEPTED)
		);

		self::assertSame(SelectionStatus::UNCLASSIFIED, $result->status()->value());
		self::assertTrue($result->changed());
	}

	public function testUnchangedResolutionReportsNoChange(): void
	{
		$criterion = $this->criterion('I1', false);
		$result = (new SelectionStatusPolicy())->evaluate(
			array($criterion),
			array(),
			array('inclusion' => array($criterion), 'exclusion' => array()),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionRule::fromName(SelectionRule::ANY),
			SelectionStatus::fromPersisted(SelectionStatus::ACCEPTED)
		);

		self::assertFalse($result->changed());
	}
}
