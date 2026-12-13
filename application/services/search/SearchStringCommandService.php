<?php

declare(strict_types=1);

require_once __DIR__ . '/../shared/ActivityLogWriter.php';
require_once __DIR__ . '/SearchStringCommandGateway.php';
require_once __DIR__ . '/../../libraries/domain/Term.php';
require_once __DIR__ . '/../../libraries/domain/Project.php';

final class SearchStringCommandService
{
	public function __construct(
		private SearchStringCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function addTerm(mixed $term, int $projectId): void
	{
		$this->validateTerm($term);
		$this->gateway->addTerm($term, $projectId);
		$this->activityLog->record('Added the term' . $term, 1, $projectId);
	}

	public function deleteTerm(mixed $term, int $projectId): void
	{
		$this->validateTerm($term);
		$this->gateway->deleteTerm($term, $projectId);
		$this->activityLog->record('Deleted the term' . $term, 1, $projectId);
	}

	public function editTerm(mixed $current, mixed $old, int $projectId): void
	{
		$this->validateTerm($current);
		$this->validateTerm($old);
		$this->gateway->editTerm($current, $old, $projectId);
		$this->activityLog->record('Edited the term ' . $old . ' for ' . $current, 1, $projectId);
	}

	public function addSynonym(mixed $synonym, mixed $term, int $projectId): void
	{
		$this->validateTerm($synonym);
		$this->validateTerm($term);
		$this->gateway->addSynonym($synonym, $term, $projectId);
		$this->activityLog->record('Added the synonym' . $synonym, 1, $projectId);
	}

	public function deleteSynonym(mixed $synonym, mixed $term, int $projectId): void
	{
		$this->validateTerm($synonym);
		$this->validateTerm($term);
		$this->gateway->deleteSynonym($synonym, $term, $projectId);
		$this->activityLog->record('Deleted the synonym' . $synonym, 1, $projectId);
	}

	public function editSynonym(mixed $current, mixed $old, mixed $term, int $projectId): void
	{
		$this->validateTerm($current);
		$this->validateTerm($old);
		$this->validateTerm($term);
		$this->gateway->editSynonym($current, $old, $term, $projectId);
		$this->activityLog->record('Edited the synonym ' . $old . ' for ' . $current, 1, $projectId);
	}

	public function editSearchStrategy(mixed $strategy, int $projectId): void
	{
		(new Project())->set_search_strategy($strategy);
		$this->gateway->editSearchStrategy($strategy, $projectId);
		$this->activityLog->record('Edited search strategy', 1, $projectId);
	}

	private function validateTerm(mixed $term): void
	{
		(new Term())->set_description($term);
	}
}
