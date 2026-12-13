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

	public function testWorkflowProjectionFieldsRemainNullableAndScalar(): void
	{
		$paper = new Paper();

		self::assertNull($paper->get_status_selection());
		self::assertNull($paper->get_status_quality());
		self::assertNull($paper->get_status_extraction());
		self::assertNull($paper->get_score());
		self::assertNull($paper->get_rule_quality());

		$paper
			->set_status_selection('1')
			->set_status_quality(5)
			->set_status_extraction(2)
			->set_score(4.5)
			->set_rule_quality('Relevant');

		self::assertSame('1', $paper->get_status_selection());
		self::assertSame(5, $paper->get_status_quality());
		self::assertSame(2, $paper->get_status_extraction());
		self::assertSame(4.5, $paper->get_score());
		self::assertSame('Relevant', $paper->get_rule_quality());
	}

	/** @dataProvider invalidWorkflowValueProvider */
	public function testItRejectsInvalidWorkflowProjectionValues(string $setter, mixed $value): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Paper())->{$setter}($value);
	}

	public function testItRejectsNonFiniteScore(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Paper())->set_score('1e999');
	}

	public function testItRejectsNonNumericScore(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Paper())->set_score('not-a-score');
	}

	/** @return array<string, array{string, mixed}> */
	public static function invalidWorkflowValueProvider(): array
	{
		return array(
			'array selection status' => array('set_status_selection', array(1)),
			'boolean extraction status' => array('set_status_extraction', false),
			'array quality status' => array('set_status_quality', array(1)),
			'object score' => array('set_score', new stdClass()),
			'array quality rule' => array('set_rule_quality', array('rule')),
		);
	}

	public function testPersistenceMetadataRemainsNullableAndTyped(): void
	{
		$paper = new Paper();

		self::assertNull($paper->get_database());
		self::assertNull($paper->get_added_at());
		self::assertNull($paper->get_updated_at());

		$paper
			->set_database('Scopus')
			->set_added_at('2026-01-01 10:00:00')
			->set_updated_at('2026-01-02 10:00:00');

		self::assertSame('Scopus', $paper->get_database());
		self::assertSame('2026-01-01 10:00:00', $paper->get_added_at());
		self::assertSame('2026-01-02 10:00:00', $paper->get_updated_at());
	}

	/** @dataProvider invalidPersistenceMetadataProvider */
	public function testItRejectsInvalidPersistenceMetadata(string $setter, mixed $value): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Paper())->{$setter}($value);
	}

	/** @return array<string, array{string, mixed}> */
	public static function invalidPersistenceMetadataProvider(): array
	{
		return array(
			'array database' => array('set_database', array('Scopus')),
			'integer added at' => array('set_added_at', 2026),
			'boolean updated at' => array('set_updated_at', false),
		);
	}
}
