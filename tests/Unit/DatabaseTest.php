<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class DatabaseTest extends TestCase
{
	public function testItStoresNameAndLink(): void
	{
		$database = new Database();

		$database->set_name('SCOPUS')->set_link('https://example.test');

		self::assertSame('SCOPUS', $database->get_name());
		self::assertSame('https://example.test', $database->get_link());
	}

	/**
	 * @dataProvider invalidValues
	 */
	public function testItRejectsInvalidValues(callable $setter): void
	{
		$this->expectException(InvalidArgumentException::class);

		$setter(new Database());
	}

	/**
	 * @return array<string, array{callable}>
	 */
	public function invalidValues(): array
	{
		return array(
			'blank name' => array(fn(Database $database) => $database->set_name('   ')),
			'null link' => array(fn(Database $database) => $database->set_link(null)),
			'array name' => array(fn(Database $database) => $database->set_name(array('SCOPUS'))),
		);
	}
}
