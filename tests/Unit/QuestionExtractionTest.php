<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class QuestionExtractionTest extends TestCase
{
	public function testItStoresQuestionAndOptionsInOrder(): void
	{
		$question = new Question_Extraction();

		$question
			->set_id(7)
			->set_description('Study type')
			->set_type('Multiple Choice List')
			->set_options('Primary')
			->set_options('Secondary');

		self::assertSame(7, $question->get_id());
		self::assertSame('Study type', $question->get_description());
		self::assertSame('Multiple Choice List', $question->get_type());
		self::assertSame(array('Primary', 'Secondary'), $question->get_options());
	}

	public function testItRejectsBlankOption(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Question_Extraction())->set_options('   ');
	}

	public function testItRejectsNonStringOption(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Question_Extraction())->set_options(array('Primary'));
	}
}
