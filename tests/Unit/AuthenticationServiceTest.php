<?php

declare(strict_types=1);

final class AuthenticationServiceTest extends PHPUnit\Framework\TestCase
{
	public function testAuthenticationServiceDelegatesLoginAndRegistration(): void
	{
		$user = new stdClass();
		$gateway = new class($user) implements AuthenticationGateway {
			public function __construct(private object $user)
			{
			}

			public function login(string $email, string $password): ?object
			{
				return $this->user;
			}

			public function isEmailUnique(string $email): bool
			{
				return true;
			}

			public function createUser(string $email, string $password, string $name): object
			{
				return $this->user;
			}

			public function findByEmail(string $email): ?object
			{
				return $this->user;
			}

			public function storeResetToken(int $userId, string $token): void
			{
			}

			public function isValidResetToken(string $token): bool
			{
				return true;
			}

			public function getUserIdByResetToken(string $token): ?int
			{
				return 7;
			}

			public function updatePassword(int $userId, string $password): void
			{
			}

			public function invalidateResetToken(string $token): void
			{
			}
		};

		$service = new AuthenticationService($gateway);
		self::assertSame($user, $service->login('user@example.test', 'password'));
		self::assertTrue($service->isEmailUnique('new@example.test'));
		self::assertSame($user, $service->createUser('new@example.test', 'hash', 'User'));
	}

	public function testAuthenticationServiceDelegatesResetTokenOperations(): void
	{
		$gateway = new class implements AuthenticationGateway {
			public function login(string $email, string $password): ?object { return null; }
			public function isEmailUnique(string $email): bool { return true; }
			public function createUser(string $email, string $password, string $name): object { return new stdClass(); }
			public function findByEmail(string $email): ?object { return null; }
			public function storeResetToken(int $userId, string $token): void { }
			public function isValidResetToken(string $token): bool { return true; }
			public function getUserIdByResetToken(string $token): ?int { return 7; }
			public function updatePassword(int $userId, string $password): void { }
			public function invalidateResetToken(string $token): void { }
		};

		$service = new AuthenticationService($gateway);
		self::assertSame(7, $service->getUserIdByResetToken('token'));
		self::assertTrue($service->isValidResetToken('token'));
	}
}
