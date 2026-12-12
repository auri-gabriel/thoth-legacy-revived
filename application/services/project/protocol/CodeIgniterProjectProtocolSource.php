<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectProtocolSource.php';

/**
 * Adapts the legacy Project domain object's planning getters to the protocol port.
 */
final class CodeIgniterProjectProtocolSource implements ProjectProtocolSource
{
	public function __construct(private object $project)
	{
	}

	public function getDomains(): array { return $this->project->get_domains(); }

	public function getLanguages(): array { return $this->project->get_languages(); }

	public function getStudyTypes(): array { return $this->project->get_study_types(); }

	public function getKeywords(): array { return $this->project->get_keywords(); }

	public function getStartDate(): ?string
	{
		$value = $this->project->get_start_date();

		return $value === null ? null : (string) $value;
	}

	public function getEndDate(): ?string
	{
		$value = $this->project->get_end_date();

		return $value === null ? null : (string) $value;
	}

	public function getResearchQuestions(): array { return $this->project->get_research_questions(); }

	public function getDatabases(): array { return $this->project->get_databases(); }

	public function getTerms(): array { return $this->project->get_terms(); }

	public function getSearchStrings(): array { return $this->project->get_search_strings(); }

	public function getSearchStrategy(): string { return (string) $this->project->get_search_strategy(); }

	public function getInclusionRule(): string { return (string) $this->project->get_inclusion_rule(); }

	public function getExclusionRule(): string { return (string) $this->project->get_exclusion_rule(); }

	public function getInclusionCriteria(): array { return $this->project->get_inclusion_criteria(); }

	public function getExclusionCriteria(): array { return $this->project->get_exclusion_criteria(); }

	public function getQualityScores(): array { return $this->project->get_quality_scores(); }

	public function getMinimumQualityScore(): object { return $this->project->get_score_min(); }

	public function getQualityQuestions(): array { return $this->project->get_questions_quality(); }

	public function getExtractionQuestions(): array { return $this->project->get_questions_extraction(); }
}
