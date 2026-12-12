<?php

declare(strict_types=1);

interface ProjectSearchReader
{
	/** @return array */
	public function search(mixed $term, ?string $email): array;
}
