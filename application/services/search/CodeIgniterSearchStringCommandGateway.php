<?php

declare(strict_types=1);

require_once __DIR__ . '/SearchStringCommandGateway.php';

final class CodeIgniterSearchStringCommandGateway implements SearchStringCommandGateway
{
	public function __construct(private object $searchStringModel)
	{
	}

	public function addTerm(mixed $term, int $projectId): void
	{
		$this->searchStringModel->add_term($term, $projectId);
	}

	public function deleteTerm(mixed $term, int $projectId): void
	{
		$this->searchStringModel->delete_term($term, $projectId);
	}

	public function editTerm(mixed $current, mixed $old, int $projectId): void
	{
		$this->searchStringModel->edit_term($current, $old, $projectId);
	}

	public function addSynonym(mixed $synonym, mixed $term, int $projectId): void
	{
		$this->searchStringModel->add_synonym($synonym, $term, $projectId);
	}

	public function deleteSynonym(mixed $synonym, mixed $term, int $projectId): void
	{
		$this->searchStringModel->delete_synonym($synonym, $term, $projectId);
	}

	public function editSynonym(mixed $current, mixed $old, mixed $term, int $projectId): void
	{
		$this->searchStringModel->edit_synonym($current, $old, $term, $projectId);
	}

	public function editSearchStrategy(mixed $strategy, int $projectId): void
	{
		$this->searchStringModel->edit_search_strategy($strategy, $projectId);
	}
}
