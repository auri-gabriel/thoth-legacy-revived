<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class QualityStatusTest extends TestCase
{
	/**
	 * @dataProvider supportedStatuses
	 */
	public function testCreatesSupportedStatus(int $value, string $name): void
	{
		$status = QualityStatus::fromPersisted($value);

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
		);
	}

	public function testAcceptsIntegralLegacyString(): void
	{
		self::assertSame(QualityStatus::REJECTED, QualityStatus::fromPersisted('2')->value());
	}

	/**
	 * @dataProvider invalidStatuses
	 */
	public function testRejectsUnsupportedStatus(int|string $value): void
	{
		$this->expectException(QualityDomainException::class);

		QualityStatus::fromPersisted($value);
	}

	/**
	 * @return array<string, array{int|string}>
	 */
	public function invalidStatuses(): array
	{
		return array(
			'zero' => array(0),
			'duplicate' => array(4),
			'total' => array(5),
			'decimal string' => array('1.0'),
		);
	}
}
