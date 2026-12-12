<?php

declare(strict_types=1);

interface SearchStringCommandGateway
{
	public function addTerm(mixed $term, int $projectId): void;
	public function deleteTerm(mixed $term, int $projectId): void;
	public function editTerm(mixed $current, mixed $old, int $projectId): void;
	public function addSynonym(mixed $synonym, mixed $term, int $projectId): void;
	public function deleteSynonym(mixed $synonym, mixed $term, int $projectId): void;
	public function editSynonym(mixed $current, mixed $old, mixed $term, int $projectId): void;
	public function editSearchStrategy(mixed $strategy, int $projectId): void;
}
