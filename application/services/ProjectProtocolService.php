<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectProtocolGateway.php';
require_once __DIR__ . '/ProjectProtocolCopier.php';

/**
	* Copies a project's planning protocol through an explicit persistence port.
	*/
final class ProjectProtocolService implements ProjectProtocolCopier
{
	public function __construct(private ProjectProtocolGateway $gateway)
	{
	}

	public function copy(int $sourceId, int $targetId): void
	{
		$source = $this->gateway->getPlanning($sourceId);

		$this->copyOverall($source, $targetId);
		$this->copyResearchQuestions($source, $targetId);
		$this->copyDatabases($source, $targetId);
		$this->copySearchStrings($source, $targetId);
		$this->copyCriteria($source, $targetId);
		$this->copyQuality($source, $targetId);
		$this->copyExtraction($source, $targetId);
	}

	private function copyOverall(object $source, int $targetId): void
	{
		foreach ($source->get_domains() as $domain) {
		$this->gateway->addDomain($domain, $targetId);
		}

		foreach ($source->get_languages() as $language) {
		$this->gateway->addLanguage($language, $targetId);
		}

		foreach ($source->get_study_types() as $studyType) {
		$this->gateway->addStudyType($studyType, $targetId);
		}

		foreach ($source->get_keywords() as $keyword) {
		$this->gateway->addKeyword($keyword, $targetId);
		}

		$this->gateway->addDate($source->get_start_date(), $source->get_end_date(), $targetId);
	}

	private function copyResearchQuestions(object $source, int $targetId): void
	{
		foreach ($source->get_research_questions() as $question) {
		$this->gateway->addResearchQuestion($question->get_id(), $question->get_description(), $targetId);
		}
	}

	private function copyDatabases(object $source, int $targetId): void
	{
		foreach ($source->get_databases() as $database) {
		$this->gateway->addDatabase($database->get_name(), $targetId);
		}
	}

	private function copySearchStrings(object $source, int $targetId): void
	{
		foreach ($source->get_terms() as $term) {
		$this->gateway->addTerm($term->get_description(), $targetId);

		foreach ($term->get_synonyms() as $synonym) {
		$this->gateway->addSynonym($synonym, $term->get_description(), $targetId);
		}
		}

		$first = true;
		foreach ($source->get_search_strings() as $searchString) {
		if ($first) {
		$this->gateway->generateGenericSearchString($searchString->get_description(), $targetId);
		$first = false;
		continue;
		}

		$databaseId = $this->gateway->getDatabaseId($searchString->get_database()->get_name());
		$projectDatabaseId = $this->gateway->getProjectDatabaseId($databaseId, $targetId);
		$this->gateway->generateSearchString($searchString->get_description(), $projectDatabaseId);
		}

		$this->gateway->editSearchStrategy($source->get_search_strategy(), $targetId);
	}

	private function copyCriteria(object $source, int $targetId): void
	{
		$this->gateway->editInclusionRule($source->get_inclusion_rule(), $targetId);
		$this->gateway->editExclusionRule($source->get_exclusion_rule(), $targetId);

		foreach ($source->get_inclusion_criteria() as $criterion) {
		$this->gateway->addCriteria($criterion->get_id(), $criterion->get_description(), $criterion->get_pre_selected(), $targetId, 'Inclusion');
		}

		foreach ($source->get_exclusion_criteria() as $criterion) {
		$this->gateway->addCriteria($criterion->get_id(), $criterion->get_description(), $criterion->get_pre_selected(), $targetId, 'Exclusion');
		}
	}

	private function copyQuality(object $source, int $targetId): void
	{
		foreach ($source->get_quality_scores() as $score) {
		$this->gateway->addGeneralQualityScore($score->get_start_interval(), $score->get_end_interval(), $score->get_description(), $targetId);
		}

		$this->gateway->editMinimumQualityScore($source->get_score_min()->get_description(), $targetId);

		foreach ($source->get_questions_quality() as $question) {
		$this->gateway->addQualityQuestion($question->get_id(), $question->get_description(), $question->get_weight(), $targetId);

		foreach ($question->get_scores() as $score) {
		$this->gateway->addQualityScore($score->get_score_rule(), $score->get_score(), $score->get_description(), $targetId, $question->get_id());
		}

		if ($question->get_min_to_approve() !== null) {
		$this->gateway->editQuestionMinimumScore($question->get_min_to_approve()->get_score(), $targetId);
		}
		}
	}

	private function copyExtraction(object $source, int $targetId): void
	{
		foreach ($source->get_questions_extraction() as $question) {
		$this->gateway->addExtractionQuestion($question->get_id(), $question->get_description(), $question->get_type(), $targetId);

		foreach ($question->get_options() as $option) {
		$this->gateway->addExtractionOption($question->get_id(), $option, $targetId);
		}
		}
	}
}
