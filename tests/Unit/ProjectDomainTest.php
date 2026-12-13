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
}
