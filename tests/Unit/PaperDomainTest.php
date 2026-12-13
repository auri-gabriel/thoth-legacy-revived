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

	public function testOptionalBibliographicFieldsAcceptNull(): void
	{
		$paper = new Paper();

		$paper->set_doi(null)->set_pages('10-20')->set_num_pages(11)->set_publisher('Press');

		self::assertNull($paper->get_doi());
		self::assertSame('10-20', $paper->get_pages());
		self::assertSame(11, $paper->get_num_pages());
		self::assertSame('Press', $paper->get_publisher());
	}

	/** @dataProvider invalidBibliographicValueProvider */
	public function testItRejectsInvalidBibliographicValues(string $setter, mixed $value): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Paper())->{$setter}($value);
	}

	/** @return array<string, array{string, mixed}> */
	public static function invalidBibliographicValueProvider(): array
	{
		return array(
			'array DOI' => array('set_doi', array('doi')),
			'integer journal' => array('set_journal', 12),
			'array pages' => array('set_pages', array('1-10')),
			'boolean number of pages' => array('set_num_pages', false),
		);
	}
}
