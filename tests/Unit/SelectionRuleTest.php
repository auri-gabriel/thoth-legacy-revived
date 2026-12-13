<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SelectionRuleTest extends TestCase
{
	/**
	 * @dataProvider supportedRules
	 */
	public function testCreatesSupportedRule(string $name): void
	{
		self::assertSame($name, SelectionRule::fromName($name)->name());
	}

	/**
	 * @return array<string, array{string}>
	 */
	public function supportedRules(): array
	{
		return array(
			'all' => array(SelectionRule::ALL),
			'at least' => array(SelectionRule::AT_LEAST),
			'any' => array(SelectionRule::ANY),
		);
	}

	/**
	 * @dataProvider invalidRules
	 */
	public function testRejectsUnsupportedRule(string $name): void
	{
		$this->expectException(SelectionDomainException::class);

		SelectionRule::fromName($name);
	}

	/**
	 * @return array<string, array{string}>
	 */
	public function invalidRules(): array
	{
		return array(
			'empty' => array(''),
			'lowercase any' => array('any'),
			'unknown' => array('None'),
		);
	}
}
