<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class QuestionQualityTest extends TestCase
{
	public function testItStoresWeightScoresAndMinimumScore(): void
	{
		$score = new Score_Quality();
		$question = new Question_Quality();

		$question
			->set_id(7)
			->set_description('Quality question')
			->set_weight('50')
			->set_min_to_approve($score)
			->set_scores($score);

		self::assertSame(50.0, $question->get_weight());
		self::assertSame($score, $question->get_min_to_approve());
		self::assertSame(array($score), $question->get_scores());
	}

	public function testItRejectsZeroWeight(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Question_Quality())->set_weight(0);
	}

	public function testItRejectsNegativeWeight(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Question_Quality())->set_weight('-1');
	}

	public function testItRejectsNonFiniteWeight(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Question_Quality())->set_weight('1e999');
	}

	public function testItRejectsInvalidScore(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Question_Quality())->set_scores(null);
	}
}
