<?php

declare(strict_types=1);

final class AuthenticationServiceTest extends PHPUnit\Framework\TestCase
{
	public function testUserIdentityAdapterMapsLegacyUserGetters(): void
	{
		$legacyUser = new class {
			public function get_id(): string { return '12'; }
			public function get_name(): string { return 'Legacy User'; }
			public function get_email(): string { return 'legacy@example.test'; }
		};

		$identity = new CodeIgniterUserIdentity($legacyUser);

		self::assertSame(12, $identity->getId());
		self::assertSame('Legacy User', $identity->getName());
		self::assertSame('legacy@example.test', $identity->getEmail());
	}

	public function testAuthenticationServiceDelegatesLoginAndRegistration(): void
	{
		$user = new class implements UserIdentity {
			public function getId(): ?int { return 7; }
			public function getName(): string { return 'User'; }
			public function getEmail(): string { return 'user@example.test'; }
		};
		$gateway = new class($user) implements AuthenticationGateway {
			public function __construct(private UserIdentity $user)
			{
			}

			public function login(string $email, string $password): ?UserIdentity
			{
				return $this->user;
			}

			public function isEmailUnique(string $email): bool
			{
				return true;
			}

			public function createUser(string $email, string $password, string $name): UserIdentity
			{
				return $this->user;
			}

			public function findByEmail(string $email): ?UserIdentity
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
			public function login(string $email, string $password): ?UserIdentity { return null; }
			public function isEmailUnique(string $email): bool { return true; }
			public function createUser(string $email, string $password, string $name): UserIdentity { return new class implements UserIdentity {
				public function getId(): ?int { return null; }
				public function getName(): string { return 'User'; }
				public function getEmail(): string { return 'user@example.test'; }
			}; }
			public function findByEmail(string $email): ?UserIdentity { return null; }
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
