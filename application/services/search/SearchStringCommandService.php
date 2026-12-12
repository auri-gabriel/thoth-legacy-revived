<?php

declare(strict_types=1);

require_once __DIR__ . '/../shared/ActivityLogWriter.php';
require_once __DIR__ . '/SearchStringCommandGateway.php';

final class SearchStringCommandService
{
	public function __construct(
		private SearchStringCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function addTerm(mixed $term, int $projectId): void
	{
		$this->gateway->addTerm($term, $projectId);
		$this->activityLog->record('Added the term' . $term, 1, $projectId);
	}

	public function deleteTerm(mixed $term, int $projectId): void
	{
		$this->gateway->deleteTerm($term, $projectId);
		$this->activityLog->record('Deleted the term' . $term, 1, $projectId);
	}

	public function editTerm(mixed $current, mixed $old, int $projectId): void
	{
		$this->gateway->editTerm($current, $old, $projectId);
		$this->activityLog->record('Edited the term ' . $old . ' for ' . $current, 1, $projectId);
	}

	public function addSynonym(mixed $synonym, mixed $term, int $projectId): void
	{
		$this->gateway->addSynonym($synonym, $term, $projectId);
		$this->activityLog->record('Added the synonym' . $synonym, 1, $projectId);
	}

	public function deleteSynonym(mixed $synonym, mixed $term, int $projectId): void
	{
		$this->gateway->deleteSynonym($synonym, $term, $projectId);
		$this->activityLog->record('Deleted the synonym' . $synonym, 1, $projectId);
	}

	public function editSynonym(mixed $current, mixed $old, mixed $term, int $projectId): void
	{
		$this->gateway->editSynonym($current, $old, $term, $projectId);
		$this->activityLog->record('Edited the synonym ' . $old . ' for ' . $current, 1, $projectId);
	}

	public function editSearchStrategy(mixed $strategy, int $projectId): void
	{
		$this->gateway->editSearchStrategy($strategy, $projectId);
		$this->activityLog->record('Edited search strategy', 1, $projectId);
	}
}
