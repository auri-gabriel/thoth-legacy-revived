<?php

declare(strict_types=1);

require_once __DIR__ . '/../shared/ActivityLogWriter.php';
require_once __DIR__ . '/SearchStringGenerationGateway.php';
require_once __DIR__ . '/SearchStringGenerator.php';

final class SearchStringGenerationService
{
	public function __construct(
		private SearchStringGenerationGateway $gateway,
		private SearchStringGenerator $generator,
		private ActivityLogWriter $activityLog
	) {
	}

	public function generate(string $database, int $projectId): string
	{
		$searchString = $this->generator->generate($this->gateway->getTerms($projectId), $database);

		if ($database === 'Generic') {
			$this->gateway->saveGeneric($searchString, $projectId);
		} else {
			$this->gateway->save($searchString, $this->gateway->getProjectDatabaseId($database, $projectId));
		}

		$this->activityLog->record('Generated search string ' . $database, 1, $projectId);

		return $searchString;
	}
}
