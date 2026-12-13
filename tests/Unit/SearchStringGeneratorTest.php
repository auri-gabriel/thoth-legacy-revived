<?php

declare(strict_types=1);

final class SearchStringGeneratorTest extends PHPUnit\Framework\TestCase
{
	public function testScopusQuotesPhrasesAndUsesOrForSynonyms(): void
	{
		$term = new class {
			public function get_description(): string { return 'machine learning'; }
			public function get_synonyms(): array { return array('ML', 'artificial intelligence'); }
		};

		self::assertSame(
			'TITLE-ABS-KEY ("machine learning" OR ML OR "artificial intelligence")',
			(new SearchStringGenerator())->generate(array($term), 'SCOPUS')
		);
	}

	public function testEngineeringVillageAddsFieldClauses(): void
	{
		$term = new class {
			public function get_description(): string { return 'software'; }
			public function get_synonyms(): array { return array('app'); }
		};

		self::assertSame(
			'(((software OR app) WN KY) AND ({english} WN LA)',
			(new SearchStringGenerator())->generate(array($term), 'ENGINEERING VILLAGE')
		);
	}
}
