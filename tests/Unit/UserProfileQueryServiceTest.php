<?php

declare(strict_types=1);

final class UserProfileQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testProfileQueryReturnsProfileFromReader(): void
	{
		$profile = array('name' => 'Ada', 'email' => 'ada@example.test');
		$reader = new class($profile) implements UserProfileReader {
			public function __construct(private ?array $profile)
			{
			}

			public function getProfile(string $email): ?array
			{
				return $this->profile;
			}
		};

		self::assertSame(
			$profile,
			(new UserProfileQueryService($reader))->get('ada@example.test')
		);
	}

	public function testProfileQueryPreservesMissingProfile(): void
	{
		$reader = new class implements UserProfileReader {
			public function getProfile(string $email): ?array
			{
				return null;
			}
		};

		self::assertNull((new UserProfileQueryService($reader))->get('missing@example.test'));
	}
}
