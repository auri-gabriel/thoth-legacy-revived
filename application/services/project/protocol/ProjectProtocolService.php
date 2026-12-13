<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectProtocolGateway.php';
require_once __DIR__ . '/ProjectProtocolCopier.php';

if (defined('BASEPATH')) {
	require_once __DIR__ . '/../../../libraries/domain/Project.php';
}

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
		$this->validateProjectIdentifier($sourceId);
		$this->validateProjectIdentifier($targetId);

		$source = $this->gateway->getPlanning($sourceId);

		$this->copyOverall($source, $targetId);
		$this->copyResearchQuestions($source, $targetId);
		$this->copyDatabases($source, $targetId);
		$this->copySearchStrings($source, $targetId);
		$this->copyCriteria($source, $targetId);
		$this->copyQuality($source, $targetId);
		$this->copyExtraction($source, $targetId);
	}

	private function validateProjectIdentifier(int $projectId): void
	{
		if (class_exists('Project')) {
			(new Project())->set_id($projectId);
			return;
		}

		if ($projectId === 0) {
			throw new InvalidArgumentException('Project Id Invalid!');
		}
	}

	private function copyOverall(ProjectProtocolSource $source, int $targetId): void
	{
		foreach ($source->getDomains() as $domain) {
		$this->gateway->addDomain($domain, $targetId);
		}

		foreach ($source->getLanguages() as $language) {
		$this->gateway->addLanguage($language, $targetId);
		}

		foreach ($source->getStudyTypes() as $studyType) {
		$this->gateway->addStudyType($studyType, $targetId);
		}

		foreach ($source->getKeywords() as $keyword) {
		$this->gateway->addKeyword($keyword, $targetId);
		}

		$this->gateway->addDate($source->getStartDate(), $source->getEndDate(), $targetId);
	}

	private function copyResearchQuestions(ProjectProtocolSource $source, int $targetId): void
	{
		foreach ($source->getResearchQuestions() as $question) {
		$this->gateway->addResearchQuestion($question->get_id(), $question->get_description(), $targetId);
		}
	}

	private function copyDatabases(ProjectProtocolSource $source, int $targetId): void
	{
		foreach ($source->getDatabases() as $database) {
		$this->gateway->addDatabase($database->get_name(), $targetId);
		}
	}

	private function copySearchStrings(ProjectProtocolSource $source, int $targetId): void
	{
		foreach ($source->getTerms() as $term) {
		$this->gateway->addTerm($term->get_description(), $targetId);

		foreach ($term->get_synonyms() as $synonym) {
		$this->gateway->addSynonym($synonym, $term->get_description(), $targetId);
		}
		}

		$first = true;
		foreach ($source->getSearchStrings() as $searchString) {
		if ($first) {
		$this->gateway->generateGenericSearchString($searchString->get_description(), $targetId);
		$first = false;
		continue;
		}

		$databaseId = $this->gateway->getDatabaseId($searchString->get_database()->get_name());
		$projectDatabaseId = $this->gateway->getProjectDatabaseId($databaseId, $targetId);
		$this->gateway->generateSearchString($searchString->get_description(), $projectDatabaseId);
		}

		$this->gateway->editSearchStrategy($source->getSearchStrategy(), $targetId);
	}

	private function copyCriteria(ProjectProtocolSource $source, int $targetId): void
	{
		$this->gateway->editInclusionRule($source->getInclusionRule(), $targetId);
		$this->gateway->editExclusionRule($source->getExclusionRule(), $targetId);

		foreach ($source->getInclusionCriteria() as $criterion) {
		$this->gateway->addCriteria($criterion->get_id(), $criterion->get_description(), $criterion->get_pre_selected(), $targetId, 'Inclusion');
		}

		foreach ($source->getExclusionCriteria() as $criterion) {
		$this->gateway->addCriteria($criterion->get_id(), $criterion->get_description(), $criterion->get_pre_selected(), $targetId, 'Exclusion');
		}
	}

	private function copyQuality(ProjectProtocolSource $source, int $targetId): void
	{
		foreach ($source->getQualityScores() as $score) {
		$this->gateway->addGeneralQualityScore($score->get_start_interval(), $score->get_end_interval(), $score->get_description(), $targetId);
		}

		$this->gateway->editMinimumQualityScore($source->getMinimumQualityScore()->get_description(), $targetId);

		foreach ($source->getQualityQuestions() as $question) {
		$this->gateway->addQualityQuestion($question->get_id(), $question->get_description(), $question->get_weight(), $targetId);

		foreach ($question->get_scores() as $score) {
		$this->gateway->addQualityScore($score->get_score_rule(), $score->get_score(), $score->get_description(), $targetId, $question->get_id());
		}

		if ($question->get_min_to_approve() !== null) {
		$this->gateway->editQuestionMinimumScore($question->get_min_to_approve()->get_score(), $targetId);
		}
		}
	}

	private function copyExtraction(ProjectProtocolSource $source, int $targetId): void
	{
		foreach ($source->getExtractionQuestions() as $question) {
		$this->gateway->addExtractionQuestion($question->get_id(), $question->get_description(), $question->get_type(), $targetId);

		foreach ($question->get_options() as $option) {
		$this->gateway->addExtractionOption($question->get_id(), $option, $targetId);
		}
		}
	}
}
