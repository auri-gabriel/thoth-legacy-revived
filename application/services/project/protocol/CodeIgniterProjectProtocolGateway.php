<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectProtocolGateway.php';
require_once __DIR__ . '/CodeIgniterProjectProtocolSource.php';

/**
 * Adapts the existing CodeIgniter models to the protocol gateway contract.
 */
final class CodeIgniterProjectProtocolGateway implements ProjectProtocolGateway
{
    public function __construct(private object $codeIgniter)
    {
        foreach (array(
            'Project_Model',
            'Overall_Model',
            'Research_Model',
            'Database_Model',
            'Search_String_Model',
            'Criteria_Model',
            'Quality_Model',
            'Extraction_Model',
        ) as $model) {
            $this->codeIgniter->load->model($model);
        }
    }

    public function getPlanning(int $projectId): ProjectProtocolSource
    {
		return new CodeIgniterProjectProtocolSource(
			$this->codeIgniter->Project_Model->get_project_planning($projectId)
		);
    }

    public function addDomain(string $domain, int $projectId): void
    {
        $this->codeIgniter->Overall_Model->add_domain($domain, $projectId);
    }

    public function addLanguage(string $language, int $projectId): void
    {
        $this->codeIgniter->Overall_Model->add_language($language, $projectId);
    }

    public function addStudyType(string $studyType, int $projectId): void
    {
        $this->codeIgniter->Overall_Model->add_study_type($studyType, $projectId);
    }

    public function addKeyword(string $keyword, int $projectId): void
    {
        $this->codeIgniter->Overall_Model->add_keywords($keyword, $projectId);
    }

    public function addDate(?string $startDate, ?string $endDate, int $projectId): void
    {
        $this->codeIgniter->Overall_Model->add_date($startDate, $endDate, $projectId);
    }

    public function addResearchQuestion(string $id, string $description, int $projectId): void
    {
        $this->codeIgniter->Research_Model->add_research_question($id, $description, $projectId);
    }

    public function addDatabase(string $name, int $projectId): void
    {
        $this->codeIgniter->Database_Model->add_database($name, $projectId);
    }

    public function addTerm(string $term, int $projectId): void
    {
        $this->codeIgniter->Search_String_Model->add_term($term, $projectId);
    }

    public function addSynonym(string $synonym, string $term, int $projectId): void
    {
        $this->codeIgniter->Search_String_Model->add_synonym($synonym, $term, $projectId);
    }

    public function generateGenericSearchString(string $description, int $projectId): void
    {
        $this->codeIgniter->Search_String_Model->generate_string_generic($description, $projectId);
    }

    public function getDatabaseId(string $name): int
    {
        return (int) $this->codeIgniter->Search_String_Model->get_id_database($name);
    }

    public function getProjectDatabaseId(int $databaseId, int $projectId): int
    {
        return (int) $this->codeIgniter->Search_String_Model->get_id_project_database($databaseId, $projectId);
    }

    public function generateSearchString(string $description, int $projectDatabaseId): void
    {
        $this->codeIgniter->Search_String_Model->generate_string($description, $projectDatabaseId);
    }

    public function editSearchStrategy(string $strategy, int $projectId): void
    {
        $this->codeIgniter->Search_String_Model->edit_search_strategy($strategy, $projectId);
    }

    public function editInclusionRule(string $rule, int $projectId): void
    {
        $this->codeIgniter->Criteria_Model->edit_inclusion_rule($rule, $projectId);
    }

    public function editExclusionRule(string $rule, int $projectId): void
    {
        $this->codeIgniter->Criteria_Model->edit_exclusion_rule($rule, $projectId);
    }

    public function addCriteria(string $id, string $description, bool $preSelected, int $projectId, string $type): void
    {
        $this->codeIgniter->Criteria_Model->add_criteria($id, $description, $preSelected, $projectId, $type);
    }

    public function addGeneralQualityScore(float $start, float $end, string $description, int $projectId): void
    {
        $this->codeIgniter->Quality_Model->add_general_quality_score($start, $end, $description, $projectId);
    }

    public function editMinimumQualityScore(string $description, int $projectId): void
    {
        $this->codeIgniter->Quality_Model->edit_min_score($description, $projectId);
    }

    public function addQualityQuestion(string $id, string $description, float $weight, int $projectId): void
    {
        $this->codeIgniter->Quality_Model->add_qa($id, $description, $weight, $projectId);
    }

    public function addQualityScore(string $rule, int $score, string $description, int $projectId, string $questionId): void
    {
        $this->codeIgniter->Quality_Model->add_score_quality($rule, $score, $description, $projectId, $questionId);
    }

    public function editQuestionMinimumScore(int $score, int $projectId): void
    {
        $this->codeIgniter->Quality_Model->edit_min_score_qa($score, $projectId);
    }

    public function addExtractionQuestion(string $id, string $description, string $type, int $projectId): void
    {
        $this->codeIgniter->Extraction_Model->add_question_extraction($id, $description, $type, $projectId);
    }

    public function addExtractionOption(string $questionId, string $option, int $projectId): void
    {
        $this->codeIgniter->Extraction_Model->add_option($questionId, $option, $projectId);
    }
}
