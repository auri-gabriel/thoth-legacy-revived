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

	/** @dataProvider supportedTypeProvider */
	public function testItAcceptsSupportedTypes(string $type): void
	{
		$question = (new Question_Extraction())->set_type($type);

		self::assertSame($type, $question->get_type());
	}

	/** @return array<string, array{string}> */
	public static function supportedTypeProvider(): array
	{
		return array(
			'text' => array('Text'),
			'multiple choice list' => array('Multiple Choice List'),
			'pick one list' => array('Pick One List'),
		);
	}

	/** @dataProvider unsupportedTypeProvider */
	public function testItRejectsUnsupportedTypes(mixed $type): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Question_Extraction())->set_type($type);
	}

	/** @return array<string, array{mixed}> */
	public static function unsupportedTypeProvider(): array
	{
		return array(
			'blank string' => array(''),
			'unknown string' => array('Numeric'),
			'integer' => array(1),
		);
	}
}
