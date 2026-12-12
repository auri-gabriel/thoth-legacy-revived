<?php

declare(strict_types=1);

final class UserProfileCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testUpdateDelegatesEmailAndFields(): void
	{
		$gateway = new class implements UserProfileCommandGateway {
			public string $email = '';
			public array $data = array();

			public function update(string $email, array $data): bool
			{
				$this->email = $email;
				$this->data = $data;
				return true;
			}
		};

		self::assertTrue(
			(new UserProfileCommandService($gateway))->update(
				'user@example.test',
				array('name' => 'Ada')
			)
		);
		self::assertSame('user@example.test', $gateway->email);
		self::assertSame(array('name' => 'Ada'), $gateway->data);
	}
}
