<?php

declare(strict_types=1);

final class ProjectSearchQueryServiceTest extends PHPUnit\Framework\TestCase
{
	public function testGuestSearchDelegatesWithoutEmail(): void
	{
		$reader = new class implements ProjectSearchReader {
			public mixed $term = null;
			public ?string $email = 'unexpected';

			public function search(mixed $term, ?string $email): array
			{
				$this->term = $term;
				$this->email = $email;
				return array('guest result');
			}
		};

		self::assertSame(
			array('guest result'),
			(new ProjectSearchQueryService($reader))->search('legacy', null)
		);
		self::assertSame('legacy', $reader->term);
		self::assertNull($reader->email);
	}

	public function testAuthenticatedSearchDelegatesWithEmail(): void
	{
		$reader = new class implements ProjectSearchReader {
			public function search(mixed $term, ?string $email): array
			{
				return array($term, $email);
			}
		};

		self::assertSame(
			array('legacy', 'user@example.test'),
			(new ProjectSearchQueryService($reader))->search('legacy', 'user@example.test')
		);
	}
}
