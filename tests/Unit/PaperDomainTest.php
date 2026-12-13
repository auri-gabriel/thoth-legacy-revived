<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class PaperDomainTest extends TestCase
{
	public function testItStoresCoreIdentity(): void
	{
		$paper = new Paper();

		$paper
			->set_id(2525)
			->set_title('A systematic review')
			->set_author('Ada Lovelace')
			->set_year(2026);

		self::assertSame(2525, $paper->get_id());
		self::assertSame('A systematic review', $paper->get_title());
		self::assertSame('Ada Lovelace', $paper->get_author());
		self::assertSame(2026, $paper->get_year());
	}

	public function testUnsetCoreIdentityRemainsNullableForPartialProjections(): void
	{
		$paper = new Paper();

		self::assertNull($paper->get_id());
		self::assertNull($paper->get_title());
		self::assertNull($paper->get_author());
		self::assertNull($paper->get_year());
	}

	/** @dataProvider invalidIdentityProvider */
	public function testItRejectsInvalidCoreIdentity(string $setter, mixed $value): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Paper())->{$setter}($value);
	}

	/** @return array<string, array{string, mixed}> */
	public static function invalidIdentityProvider(): array
	{
		return array(
			'zero id' => array('set_id', 0),
			'blank title' => array('set_title', '   '),
			'non-string author' => array('set_author', 12),
			'empty year' => array('set_year', ''),
		);
	}

	public function testSettersReturnThePaperForHydrationComposition(): void
	{
		$paper = new Paper();

		self::assertSame(
			$paper,
			$paper->set_id(2525)->set_title('Review')->set_author('Ada')->set_year('2026')
		);
	}
}
