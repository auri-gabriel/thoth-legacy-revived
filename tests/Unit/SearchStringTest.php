<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SearchStringTest extends TestCase
{
	public function testItStoresDescriptionAndDatabase(): void
	{
		$database = new Database();
		$database->set_name('SCOPUS')->set_link('https://example.test');
		$searchString = new Search_String();

		$searchString->set_description('TITLE-ABS-KEY (review)')->set_database($database);

		self::assertSame('TITLE-ABS-KEY (review)', $searchString->get_description());
		self::assertSame($database, $searchString->get_database());
	}

	public function testItRejectsBlankDescription(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Search_String())->set_description('   ');
	}

	public function testItRejectsInvalidDatabase(): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Search_String())->set_database(null);
	}
}
