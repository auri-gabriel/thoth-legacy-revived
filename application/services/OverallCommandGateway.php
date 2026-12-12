<?php

declare(strict_types=1);

interface OverallCommandGateway
{
	public function addDomain(mixed $domain, int $projectId): void;
	public function deleteDomain(mixed $domain, int $projectId): void;
	public function editDomain(mixed $current, mixed $old, int $projectId): void;
	public function addLanguage(mixed $language, int $projectId): void;
	public function deleteLanguage(mixed $language, int $projectId): void;
	public function addStudyType(mixed $studyType, int $projectId): void;
	public function deleteStudyType(mixed $studyType, int $projectId): void;
	public function addKeywords(mixed $keywords, int $projectId): void;
	public function deleteKeywords(mixed $keywords, int $projectId): void;
	public function editKeywords(mixed $current, mixed $old, int $projectId): void;
	public function addDate(mixed $startDate, mixed $endDate, int $projectId): void;
}
