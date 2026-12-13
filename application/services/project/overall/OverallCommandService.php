<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/OverallCommandGateway.php';
require_once __DIR__ . '/../../../libraries/domain/Project.php';

final class OverallCommandService
{
	public function __construct(
		private OverallCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function addDomain(mixed $domain, int $projectId): void
	{
		$this->validateCollectionValue($domain, 'set_domains');
		$this->gateway->addDomain($domain, $projectId);
		$this->activityLog->record('Added the domain ' . $domain, 1, $projectId);
	}

	public function deleteDomain(mixed $domain, int $projectId): void
	{
		$this->validateCollectionValue($domain, 'set_domains');
		$this->gateway->deleteDomain($domain, $projectId);
		$this->activityLog->record('Deleted the domain ' . $domain, 1, $projectId);
	}

	public function editDomain(mixed $current, mixed $old, int $projectId): void
	{
		$this->validateCollectionValue($current, 'set_domains');
		$this->validateCollectionValue($old, 'set_domains');
		$this->gateway->editDomain($current, $old, $projectId);
		$this->activityLog->record('Edited the domain ' . $old . ' for ' . $current, 1, $projectId);
	}

	public function addLanguage(mixed $language, int $projectId): void
	{
		$this->validateCollectionValue($language, 'set_languages');
		$this->gateway->addLanguage($language, $projectId);
		$this->activityLog->record('Added the language ' . $language, 1, $projectId);
	}

	public function deleteLanguage(mixed $language, int $projectId): void
	{
		$this->validateCollectionValue($language, 'set_languages');
		$this->gateway->deleteLanguage($language, $projectId);
		$this->activityLog->record('Deleted the language ' . $language, 1, $projectId);
	}

	public function addStudyType(mixed $studyType, int $projectId): void
	{
		$this->validateCollectionValue($studyType, 'set_study_types');
		$this->gateway->addStudyType($studyType, $projectId);
		$this->activityLog->record('Added the study type ' . $studyType, 1, $projectId);
	}

	public function deleteStudyType(mixed $studyType, int $projectId): void
	{
		$this->validateCollectionValue($studyType, 'set_study_types');
		$this->gateway->deleteStudyType($studyType, $projectId);
		$this->activityLog->record('Deleted the study type ' . $studyType, 1, $projectId);
	}

	public function addKeywords(mixed $keywords, int $projectId): void
	{
		$this->validateCollectionValue($keywords, 'set_keywords');
		$this->gateway->addKeywords($keywords, $projectId);
		$this->activityLog->record('Added the keywords ' . $keywords, 1, $projectId);
	}

	public function deleteKeywords(mixed $keywords, int $projectId): void
	{
		$this->validateCollectionValue($keywords, 'set_keywords');
		$this->gateway->deleteKeywords($keywords, $projectId);
		$this->activityLog->record('Deleted the keyword ' . $keywords, 1, $projectId);
	}

	public function editKeywords(mixed $current, mixed $old, int $projectId): void
	{
		$this->validateCollectionValue($current, 'set_keywords');
		$this->validateCollectionValue($old, 'set_keywords');
		$this->gateway->editKeywords($current, $old, $projectId);
		$this->activityLog->record('Edited the keywords ' . $old . ' for ' . $current, 1, $projectId);
	}

	public function addDate(mixed $startDate, mixed $endDate, int $projectId): void
	{
		(new Project())
			->set_start_date($startDate)
			->set_end_date($endDate);

		$this->gateway->addDate($startDate, $endDate, $projectId);
		$this->activityLog->record('Added the start date ' . $startDate . ' and end date ' . $endDate, 1, $projectId);
	}

	private function validateCollectionValue(mixed $value, string $setter): void
	{
		$project = new Project();
		$project->{$setter}(array($value));
	}
}
