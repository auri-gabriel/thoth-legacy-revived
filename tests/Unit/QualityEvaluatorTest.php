<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class QualityEvaluatorTest extends TestCase
{
	public function testCalculatesWeightedAcceptedScore(): void
	{
		$result = (new QualityEvaluator())->evaluate(
			array('q1' => 8),
			array('q1' => 100),
			array('q1' => 5),
			5,
			array('q1')
		);

		self::assertSame(8.0, $result->score());
		self::assertSame(QualityStatus::ACCEPTED, $result->status()->value());
	}

	public function testMinimumAnswerOrProjectScoreRejectsCompleteEvaluation(): void
	{
		$evaluator = new QualityEvaluator();

		self::assertSame(
			QualityStatus::REJECTED,
			$evaluator->evaluate(array('q1' => 4), array('q1' => 100), array('q1' => 5), 0, array('q1'))->status()->value()
		);
		self::assertSame(
			QualityStatus::REJECTED,
			$evaluator->evaluate(array('q1' => 8), array('q1' => 100), array('q1' => 5), 9, array('q1'))->status()->value()
		);
	}

	public function testMissingAnswerOverridesRejectionWithUnclassified(): void
	{
		$result = (new QualityEvaluator())->evaluate(
			array('q1' => 4),
			array('q1' => 50, 'q2' => 50),
			array('q1' => 5, 'q2' => 5),
			5,
			array('q1', 'q2')
		);

		self::assertSame(2.0, $result->score());
		self::assertSame(QualityStatus::UNCLASSIFIED, $result->status()->value());
	}

	public function testSparseQuestionIdentifiersRemainAddressable(): void
	{
		$result = (new QualityEvaluator())->evaluate(
			array(179 => 100),
			array(179 => 100),
			array(179 => 0),
			0,
			array(179)
		);

		self::assertSame(100.0, $result->score());
		self::assertSame(QualityStatus::ACCEPTED, $result->status()->value());
	}

	public function testWrongQuestionIdentifierSetRemainsUnclassified(): void
	{
		$result = (new QualityEvaluator())->evaluate(
			array('q2' => 100),
			array('q2' => 100),
			array(),
			0,
			array('q1')
		);

		self::assertSame(100.0, $result->score());
		self::assertSame(QualityStatus::UNCLASSIFIED, $result->status()->value());
	}

	/** @dataProvider nonPositiveWeightProvider */
	public function testRejectsNonPositiveWeights(mixed $weight): void
	{
		$this->expectException(QualityDomainException::class);

		(new QualityEvaluator())->evaluate(array('q1' => 1), array('q1' => $weight), array(), 0, array('q1'));
	}

	/** @return array<string, array{mixed}> */
	public static function nonPositiveWeightProvider(): array
	{
		return array(
			'zero' => array(0),
			'negative' => array('-1'),
		);
	}

	/**
	 * @dataProvider invalidConfiguration
	 */
	public function testRejectsInvalidConfiguration(callable $calculation): void
	{
		$this->expectException(QualityDomainException::class);

		$calculation();
	}

	/**
	 * @return array<string, array{callable}>
	 */
	public function invalidConfiguration(): array
	{
		return array(
			'missing weight' => array(fn() => (new QualityEvaluator())->evaluate(array('q1' => 1), array(), array(), 0, array('q1'))),
			'non numeric answer' => array(fn() => (new QualityEvaluator())->evaluate(array('q1' => 'bad'), array('q1' => 100), array(), 0, array('q1'))),
			'non numeric minimum' => array(fn() => (new QualityEvaluator())->evaluate(array('q1' => 1), array('q1' => 100), array('q1' => 'bad'), 0, array('q1'))),
			'minimum without configuration' => array(fn() => (new QualityEvaluator())->evaluate(array(), array(), array('q1' => 1), 0, array())),
		);
	}
}
