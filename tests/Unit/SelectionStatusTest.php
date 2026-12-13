<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SelectionStatusTest extends TestCase
{
	/**
	 * @dataProvider supportedStatuses
	 */
	public function testCreatesSupportedStatus(int $value, string $name): void
	{
		$status = SelectionStatus::fromPersisted($value);

		self::assertSame($value, $status->value());
		self::assertSame($name, $status->name());
	}

	/**
	 * @return array<string, array{int, string}>
	 */
	public function supportedStatuses(): array
	{
		return array(
			'accepted' => array(1, 'Accepted'),
			'rejected' => array(2, 'Rejected'),
			'unclassified' => array(3, 'Unclassified'),
			'duplicate' => array(4, 'Duplicate'),
			'removed' => array(5, 'Removed'),
		);
	}

	public function testAcceptsIntegralLegacyString(): void
	{
		self::assertSame(SelectionStatus::DUPLICATE, SelectionStatus::fromPersisted('4')->value());
	}

	/**
	 * @dataProvider invalidStatuses
	 */
	public function testRejectsInvalidStatus(int|string $value): void
	{
		$this->expectException(SelectionDomainException::class);

		SelectionStatus::fromPersisted($value);
	}

	/**
	 * @return array<string, array{int|string}>
	 */
	public function invalidStatuses(): array
	{
		return array(
			'zero' => array(0),
			'unknown integer' => array(6),
			'negative integer string' => array('-1'),
			'decimal string' => array('1.0'),
			'word' => array('accepted'),
		);
	}

	public function testDuplicateAndRemovedStatusesAreProtected(): void
	{
		self::assertTrue(SelectionStatus::fromPersisted(4)->isProtected());
		self::assertTrue(SelectionStatus::fromPersisted(5)->isProtected());
		self::assertFalse(SelectionStatus::fromPersisted(1)->isProtected());
	}

	public function testStatusesWithSameValueAreEqual(): void
	{
		self::assertTrue(
			SelectionStatus::fromPersisted(1)->equals(SelectionStatus::fromPersisted('1'))
		);
	}
}
