<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectProtocolSource.php';

/**
 * Persistence operations required to copy a project planning protocol.
 */
interface ProjectProtocolGateway
{
    public function getPlanning(int $projectId): ProjectProtocolSource;

    public function addDomain(string $domain, int $projectId): void;
    public function addLanguage(string $language, int $projectId): void;
    public function addStudyType(string $studyType, int $projectId): void;
    public function addKeyword(string $keyword, int $projectId): void;
    public function addDate(?string $startDate, ?string $endDate, int $projectId): void;

    public function addResearchQuestion(string $id, string $description, int $projectId): void;
    public function addDatabase(string $name, int $projectId): void;

    public function addTerm(string $term, int $projectId): void;
    public function addSynonym(string $synonym, string $term, int $projectId): void;
    public function generateGenericSearchString(string $description, int $projectId): void;
    public function getDatabaseId(string $name): int;
    public function getProjectDatabaseId(int $databaseId, int $projectId): int;
    public function generateSearchString(string $description, int $projectDatabaseId): void;
    public function editSearchStrategy(string $strategy, int $projectId): void;

    public function editInclusionRule(string $rule, int $projectId): void;
    public function editExclusionRule(string $rule, int $projectId): void;
    public function addCriteria(string $id, string $description, bool $preSelected, int $projectId, string $type): void;

    public function addGeneralQualityScore(int $start, int $end, string $description, int $projectId): void;
    public function editMinimumQualityScore(string $description, int $projectId): void;
    public function addQualityQuestion(string $id, string $description, int $weight, int $projectId): void;
    public function addQualityScore(string $rule, int $score, string $description, int $projectId, string $questionId): void;
    public function editQuestionMinimumScore(int $score, int $projectId): void;

    public function addExtractionQuestion(string $id, string $description, string $type, int $projectId): void;
    public function addExtractionOption(string $questionId, string $option, int $projectId): void;
}
