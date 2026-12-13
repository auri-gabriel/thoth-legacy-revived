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

	/** @dataProvider invalidTextCollectionProvider */
	public function testItRejectsInvalidTextCollectionElements(string $setter, array $value): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Project())->{$setter}($value);
	}

	/** @return array<string, array{string, array<mixed>}> */
	public static function invalidTextCollectionProvider(): array
	{
		return array(
			'non-string domain' => array('set_domains', array(12)),
			'blank language' => array('set_languages', array('   ')),
			'null study type' => array('set_study_types', array(null)),
			'boolean keyword' => array('set_keywords', array(false)),
		);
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

	public function testWorkflowProgressAndDatesSupportPartialHydration(): void
	{
		$project = new Project();

		self::assertNull($project->get_planning());
		self::assertNull($project->get_start_date());
		self::assertNull($project->get_end_date());

		$project
			->set_planning(100.0)
			->set_import('25.00')
			->set_selection(0)
			->set_quality(null)
			->set_extraction(50)
			->set_start_date('2026-01-01')
			->set_end_date('2026-12-31');

		self::assertSame(100.0, $project->get_planning());
		self::assertSame('25.00', $project->get_import());
		self::assertSame(0, $project->get_selection());
		self::assertNull($project->get_quality());
		self::assertSame(50, $project->get_extraction());
		self::assertSame('2026-01-01', $project->get_start_date());
		self::assertSame('2026-12-31', $project->get_end_date());
	}

	/** @dataProvider invalidWorkflowStateProvider */
	public function testItRejectsInvalidWorkflowStateValues(string $setter, mixed $value): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Project())->{$setter}($value);
	}

	public function testItRejectsAStartDateAfterTheEndDate(): void
	{
		$project = (new Project())->set_end_date('2026-01-01');

		$this->expectException(InvalidArgumentException::class);

		$project->set_start_date('2026-01-02');
	}

	public function testItRejectsAnEndDateBeforeTheStartDate(): void
	{
		$project = (new Project())->set_start_date('2026-01-02');

		$this->expectException(InvalidArgumentException::class);

		$project->set_end_date('2026-01-01');
	}

	/** @dataProvider invalidDateProvider */
	public function testItRejectsInvalidCalendarDates(mixed $date): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Project())->set_start_date($date);
	}

	/** @return array<string, array{mixed}> */
	public static function invalidDateProvider(): array
	{
		return array(
			'blank date' => array(''),
			'wrong format' => array('01/01/2026'),
			'impossible date' => array('2026-02-30'),
		);
	}

	/** @return array<string, array{string, mixed}> */
	public static function invalidWorkflowStateProvider(): array
	{
		return array(
			'array progress' => array('set_planning', array(100)),
			'boolean progress' => array('set_quality', false),
			'object progress' => array('set_extraction', new stdClass()),
			'blank start date' => array('set_start_date', '   '),
			'non-string end date' => array('set_end_date', 2026),
		);
	}

	public function testProjectConfigurationPreservesOptionalValues(): void
	{
		$project = new Project();
		$minimum = new stdClass();

		self::assertNull($project->get_inclusion_rule());
		self::assertNull($project->get_exclusion_rule());
		self::assertNull($project->get_search_strategy());
		self::assertNull($project->get_score_min());
		self::assertNull($project->get_has_date());

		$project
			->set_inclusion_rule(null)
			->set_exclusion_rule('Any')
			->set_search_strategy('')
			->set_score_min($minimum)
			->set_has_date(true);

		self::assertNull($project->get_inclusion_rule());
		self::assertSame('Any', $project->get_exclusion_rule());
		self::assertSame('', $project->get_search_strategy());
		self::assertSame($minimum, $project->get_score_min());
		self::assertTrue($project->get_has_date());
	}

	/** @dataProvider invalidConfigurationProvider */
	public function testItRejectsInvalidConfigurationValues(string $setter, mixed $value): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new Project())->{$setter}($value);
	}

	/** @return array<string, array{string, mixed}> */
	public static function invalidConfigurationProvider(): array
	{
		return array(
			'integer inclusion rule' => array('set_inclusion_rule', 1),
			'array exclusion rule' => array('set_exclusion_rule', array('Any')),
			'boolean search strategy' => array('set_search_strategy', false),
			'scalar minimum score' => array('set_score_min', 1),
			'string date flag' => array('set_has_date', 'true'),
		);
	}
}
