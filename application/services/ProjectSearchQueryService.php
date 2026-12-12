<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectSearchReader.php';

final class ProjectSearchQueryService
{
	public function __construct(private ProjectSearchReader $reader)
	{
	}

	/** @return array<int, mixed> */
	public function search(mixed $term, ?string $email): array
	{
		return $this->reader->search($term, $email);
	}
}
