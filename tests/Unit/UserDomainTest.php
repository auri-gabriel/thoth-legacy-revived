<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class UserDomainTest extends TestCase
{
	public function testItStoresIdentityAndOptionalProfileData(): void
	{
		$user = new User();

		$user
			->set_id(7)
			->set_name('Ada Lovelace')
			->set_email('ada@example.test')
			->set_password('password-hash')
			->set_level('Administrator')
			->set_institution('Analytical Engine Institute')
			->set_lattes_link('https://lattes.example.test/ada');

		self::assertSame(7, $user->get_id());
		self::assertSame('Ada Lovelace', $user->get_name());
		self::assertSame('ada@example.test', $user->get_email());
		self::assertSame('password-hash', $user->get_password());
		self::assertSame('Administrator', $user->get_level());
		self::assertSame('Analytical Engine Institute', $user->get_institution());
		self::assertSame('https://lattes.example.test/ada', $user->get_lattes_link());
	}

	public function testUnsetProjectionFieldsRemainNullable(): void
	{
		$user = new User();

		self::assertNull($user->get_id());
		self::assertNull($user->get_name());
		self::assertNull($user->get_email());
		self::assertNull($user->get_password());
		self::assertNull($user->get_level());
		self::assertNull($user->get_institution());
		self::assertNull($user->get_lattes_link());
	}

	/** @dataProvider invalidFieldProvider */
	public function testItRejectsInvalidFieldValues(string $setter, mixed $value): void
	{
		$this->expectException(InvalidArgumentException::class);

		(new User())->{$setter}($value);
	}

	/** @return array<string, array{string, mixed}> */
	public static function invalidFieldProvider(): array
	{
		return array(
			'blank name' => array('set_name', '   '),
			'non-string email' => array('set_email', 12),
			'empty password' => array('set_password', ''),
			'blank level' => array('set_level', '   '),
			'null institution' => array('set_institution', null),
			'array lattes link' => array('set_lattes_link', array('url')),
			'zero id' => array('set_id', 0),
		);
	}

	public function testSettersReturnTheUserForHydrationComposition(): void
	{
		$user = new User();

		self::assertSame($user, $user->set_name('Ada')->set_email('ada@example.test')->set_level('Reviewer'));
	}
}
