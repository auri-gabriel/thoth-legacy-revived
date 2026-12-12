<?php

declare(strict_types=1);

final class UserProfileCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testUpdateDelegatesEmailAndFields(): void
	{
		$gateway = new class implements UserProfileCommandGateway {
			public function isEmailUnique(string $email): bool
			{
				return true;
			}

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

	public function testEmailUniquenessDelegatesToGateway(): void
	{
		$gateway = new class implements UserProfileCommandGateway {
			public function isEmailUnique(string $email): bool
			{
				return $email === 'available@example.test';
			}

			public function update(string $email, array $data): bool
			{
				return true;
			}
		};

		$service = new UserProfileCommandService($gateway);
		self::assertTrue($service->isEmailUnique('available@example.test'));
		self::assertFalse($service->isEmailUnique('used@example.test'));
	}
}
