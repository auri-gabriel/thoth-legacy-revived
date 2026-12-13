<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class QualityPlanningEntitiesTest extends TestCase
{
	public function testItStoresGeneralQualityScore(): void
	{
		$score = new Quality_Score();
		$score->set_start_interval('0')->set_end_interval(5)->set_description('Low');

		self::assertSame(0.0, $score->get_start_interval());
		self::assertSame(5, $score->get_end_interval());
		self::assertSame('Low', $score->get_description());
	}

	public function testItStoresQuestionScore(): void
	{
		$score = new Score_Quality();
		$score->set_score_rule('yes')->set_score('5')->set_description('Accepted answer');

		self::assertSame('yes', $score->get_score_rule());
		self::assertSame(5.0, $score->get_score());
		self::assertSame('Accepted answer', $score->get_description());
	}

	public function testItRejectsBlankScoreRule(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Score_Quality())->set_score_rule('   ');
	}

	public function testItRejectsReversedIntervalsRegardlessOfHydrationOrder(): void
	{
		$score = new Quality_Score();
		$score->set_end_interval(5);

		$this->expectException(InvalidArgumentException::class);

		$score->set_start_interval(6);
	}

	public function testItRejectsReversedIntervalsWhenStartIsHydratedFirst(): void
	{
		$score = new Quality_Score();
		$score->set_start_interval(5);

		$this->expectException(InvalidArgumentException::class);

		$score->set_end_interval(4);
	}

	public function testItRejectsNonFiniteIntervalBounds(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Quality_Score())->set_start_interval('1e999');
	}

	public function testItRejectsNonFiniteQuestionScores(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Score_Quality())->set_score('1e999');
	}
}
