<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ProjectDomainTest extends TestCase
{
	public function testItStoresCoreMetadata(): void
	{
		$project = new Project();

		$project
			->set_id(12)
			->set_title('Systematic review')
			->set_description('Review description')
			->set_objectives('Review objectives')
			->set_created_by('Ada Lovelace');

		self::assertSame(12, $project->get_id());
		self::assertSame('Systematic review', $project->get_title());
		self::assertSame('Review description', $project->get_description());
		self::assertSame('Review objectives', $project->get_objectives());
		self::assertSame('Ada Lovelace', $project->get_created_by());
	}

	public function testUnsetCoreMetadataRemainsNullableForPartialProjections(): void
	{
		$project = new Project();

		self::assertNull($project->get_id());
		self::assertNull($project->get_title());
		self::assertNull($project->get_description());
		self::assertNull($project->get_objectives());
		self::assertNull($project->get_created_by());
	}

	/** @dataProvider invalidMetadataProvider */
	public function testItRejectsInvalidCoreMetadata(string $setter, mixed $value): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Project())->{$setter}($value);
	}

	/** @return array<string, array{string, mixed}> */
	public static function invalidMetadataProvider(): array
	{
		return array(
			'zero id' => array('set_id', 0),
			'blank title' => array('set_title', '   '),
			'non-string description' => array('set_description', 12),
			'empty objectives' => array('set_objectives', ''),
			'null creator' => array('set_created_by', null),
		);
	}

	public function testSettersReturnTheProjectForHydrationComposition(): void
	{
		$project = new Project();

		self::assertSame(
			$project,
			$project->set_id(12)->set_title('Review')->set_description('Description')
		);
	}

	public function testCollectionStateDefaultsToEmptyAndSupportsHydration(): void
	{
		$project = new Project();

		self::assertSame(array(), $project->get_domains());
		self::assertSame(array(), $project->get_members());
		self::assertSame($project, $project->set_domains(array('Software'))->set_members(array('Ada')));
		self::assertSame(array('Software'), $project->get_domains());
		self::assertSame(array('Ada'), $project->get_members());
	}

	/** @dataProvider invalidCollectionProvider */
	public function testItRejectsNonArrayCollectionValues(string $setter, mixed $value): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Project())->{$setter}($value);
	}

	/** @return array<string, array{string, mixed}> */
	public static function invalidCollectionProvider(): array
	{
		return array(
			'errors' => array('set_errors', 'error'),
			'domains' => array('set_domains', null),
			'languages' => array('set_languages', 'English'),
			'study types' => array('set_study_types', 1),
			'keywords' => array('set_keywords', false),
			'research questions' => array('set_research_questions', null),
			'databases' => array('set_databases', 'SCOPUS'),
			'search strings' => array('set_search_strings', null),
			'inclusion criteria' => array('set_inclusion_criteria', 'criterion'),
			'exclusion criteria' => array('set_exclusion_criteria', null),
			'quality questions' => array('set_questions_quality', 'question'),
			'extraction questions' => array('set_questions_extraction', null),
			'papers' => array('set_papers', 'paper'),
			'terms' => array('set_terms', null),
			'members' => array('set_members', 'member'),
			'quality scores' => array('set_quality_scores', null),
		);
	}
}
