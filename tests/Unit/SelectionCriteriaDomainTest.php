<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SelectionCriteriaDomainTest extends TestCase
{
	/**
	 * @dataProvider criteriaTypes
	 */
	public function testCriteriaStoreTypedValues(string $class): void
	{
		$criteria = new $class();
		$criteria->set_id(7)->set_description('Relevant')->set_pre_selected(true);

		self::assertSame(7, $criteria->get_id());
		self::assertSame('Relevant', $criteria->get_description());
		self::assertTrue($criteria->get_pre_selected());
	}

	/**
	 * @return array<string, array{class-string}>
	 */
	public function criteriaTypes(): array
	{
		return array(
			'inclusion' => array(Inclusion_Criteria::class),
			'exclusion' => array(Exclusion_Criteria::class),
		);
	}

	public function testCriteriaRejectBlankDescription(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Inclusion_Criteria())->set_description('   ');
	}

	public function testCriteriaRejectNonBooleanPreselection(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Exclusion_Criteria())->set_pre_selected(null);
	}
}
