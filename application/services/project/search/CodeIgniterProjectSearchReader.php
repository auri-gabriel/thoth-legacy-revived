<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectSearchReader.php';

final class CodeIgniterProjectSearchReader implements ProjectSearchReader
{
	public function __construct(private object $userModel)
	{
	}

	public function search(mixed $term, ?string $email): array
	{
		if ($email === null) {
			return $this->userModel->search_project($term);
		}

		return $this->userModel->search_project_logged($term, $email);
	}
}
