<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ResearchQuestionTest extends TestCase
{
	public function testItStoresIdentifierAndDescription(): void
	{
		$question = new ResearchQuestion();

		$question->set_id(7)->set_description('What is the effect?');

		self::assertSame(7, $question->get_id());
		self::assertSame('What is the effect?', $question->get_description());
	}

	public function testItRejectsBlankDescription(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new ResearchQuestion())->set_description('   ');
	}

	public function testItRejectsZeroIdentifier(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new ResearchQuestion())->set_id(0);
	}
}
