<?php

declare(strict_types=1);

final class QualityScoreCalculatorTest extends PHPUnit\Framework\TestCase
{
	public function testCalculatesWeightedAcceptedScore(): void
	{
		self::assertSame(
			array('score' => 8.0, 'status' => QualityScoreCalculator::ACCEPTED),
			(new QualityScoreCalculator())->calculate(
				array('q1' => 8),
				array('q1' => 100),
				array('q1' => 5),
				5,
				array('q1')
			)
		);
	}

	public function testMinimumAnswerOrProjectScoreRejectsPaper(): void
	{
		$calculator = new QualityScoreCalculator();

		self::assertSame(
			QualityScoreCalculator::REJECTED,
			$calculator->calculate(array('q1' => 4), array('q1' => 100), array('q1' => 5), 0, array('q1'))['status']
		);
		self::assertSame(
			QualityScoreCalculator::REJECTED,
			$calculator->calculate(array('q1' => 8), array('q1' => 100), array('q1' => 5), 9, array('q1'))['status']
		);
	}

	public function testMissingAnswerProducesUnclassifiedStatus(): void
	{
		self::assertSame(
			array('score' => 4.0, 'status' => QualityScoreCalculator::UNCLASSIFIED),
			(new QualityScoreCalculator())->calculate(
				array('q1' => 8),
				array('q1' => 50, 'q2' => 50),
				array('q1' => 5, 'q2' => 5),
				5,
				array('q1', 'q2')
			)
		);
	}

	public function testSparseQuestionIdentifiersRemainAddressable(): void
	{
		self::assertSame(
			array('score' => 100.0, 'status' => QualityScoreCalculator::ACCEPTED),
			(new QualityScoreCalculator())->calculate(
				array(179 => 100),
				array(179 => 100),
				array(179 => 0),
				0,
				array(179)
			)
		);
	}
}
