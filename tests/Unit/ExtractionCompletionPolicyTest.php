<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ExtractionCompletionPolicyTest extends TestCase
{
	public function testEqualCountsAreAccepted(): void
	{
		self::assertSame(
			ExtractionCompletionStatus::ACCEPTED,
			(new ExtractionCompletionPolicy())->resolve(3, 3)->value()
		);
	}

	public function testEmptyQuestionSetIsAccepted(): void
	{
		self::assertSame(
			ExtractionCompletionStatus::ACCEPTED,
			(new ExtractionCompletionPolicy())->resolve(0, 0)->value()
		);
	}

	public function testUnequalCountsAreRejected(): void
	{
		self::assertSame(
			ExtractionCompletionStatus::REJECTED,
			(new ExtractionCompletionPolicy())->resolve(3, 2)->value()
		);
		self::assertSame(
			ExtractionCompletionStatus::REJECTED,
			(new ExtractionCompletionPolicy())->resolve(2, 3)->value()
		);
	}

	/**
	 * @dataProvider invalidCounts
	 */
	public function testNegativeCountsAreRejected(int $configured, int $answered): void
	{
		$this->expectException(ExtractionDomainException::class);

		(new ExtractionCompletionPolicy())->resolve($configured, $answered);
	}

	/**
	 * @return array<string, array{int, int}>
	 */
	public function invalidCounts(): array
	{
		return array(
			'negative configured count' => array(-1, 0),
			'negative answered count' => array(0, -1),
		);
	}
}
