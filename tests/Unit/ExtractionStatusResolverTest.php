<?php

declare(strict_types=1);

final class ExtractionStatusResolverTest extends PHPUnit\Framework\TestCase
{
	public function testAllAnsweredQuestionsAreAccepted(): void
	{
		self::assertSame(
			array('change' => true, 'status' => ExtractionStatusResolver::ACCEPTED),
			(new ExtractionStatusResolver())->resolve(3, 3, 2)
		);
	}

	public function testMissingAnswerRejectsExtraction(): void
	{
		self::assertSame(
			array('change' => false, 'status' => ExtractionStatusResolver::REJECTED),
			(new ExtractionStatusResolver())->resolve(3, 2, '2')
		);
	}

	public function testEmptyQuestionSetIsAccepted(): void
	{
		self::assertSame(
			array('change' => true, 'status' => ExtractionStatusResolver::ACCEPTED),
			(new ExtractionStatusResolver())->resolve(0, 0, 2)
		);
	}
}
