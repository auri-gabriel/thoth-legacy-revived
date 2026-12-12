<?php

declare(strict_types=1);

require_once __DIR__ . '/OverallCommandGateway.php';

final class CodeIgniterOverallCommandGateway implements OverallCommandGateway
{
	public function __construct(private object $overallModel)
	{
	}

	public function addDomain(mixed $domain, int $projectId): void
	{
		$this->overallModel->add_domain($domain, $projectId);
	}

	public function deleteDomain(mixed $domain, int $projectId): void
	{
		$this->overallModel->delete_domain($domain, $projectId);
	}

	public function editDomain(mixed $current, mixed $old, int $projectId): void
	{
		$this->overallModel->edit_domain($current, $old, $projectId);
	}

	public function addLanguage(mixed $language, int $projectId): void
	{
		$this->overallModel->add_language($language, $projectId);
	}

	public function deleteLanguage(mixed $language, int $projectId): void
	{
		$this->overallModel->delete_language($language, $projectId);
	}

	public function addStudyType(mixed $studyType, int $projectId): void
	{
		$this->overallModel->add_study_type($studyType, $projectId);
	}

	public function deleteStudyType(mixed $studyType, int $projectId): void
	{
		$this->overallModel->delete_study_type($studyType, $projectId);
	}

	public function addKeywords(mixed $keywords, int $projectId): void
	{
		$this->overallModel->add_keywords($keywords, $projectId);
	}

	public function deleteKeywords(mixed $keywords, int $projectId): void
	{
		$this->overallModel->delete_keywords($keywords, $projectId);
	}

	public function editKeywords(mixed $current, mixed $old, int $projectId): void
	{
		$this->overallModel->edit_keywords($current, $old, $projectId);
	}

	public function addDate(mixed $startDate, mixed $endDate, int $projectId): void
	{
		$this->overallModel->add_date($startDate, $endDate, $projectId);
	}
}
