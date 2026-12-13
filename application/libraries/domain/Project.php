<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

/*
* Class to represent the Project;
*/

class Project
{
	private int|string|null $id = null;
	private ?string $title = null;
	private ?string $description = null;
	private ?string $objectives = null;
	private ?string $created_by = null;
	private ?string $start_date = null;
	private ?string $end_date = null;
	private ?bool $has_date = null;
	private ?string $inclusion_rule = null;
	private ?string $exclusion_rule = null;
	private ?object $score_min = null;
	private array $domains = array();
	private array $languages = array();
	private array $study_types = array();
	private array $keywords = array();
	private array $research_questions = array();
	private array $databases = array();
	private array $search_strings = array();
	private ?string $search_strategy = null;
	private array $inclusion_criteria = array();
	private array $exclusion_criteria = array();
	private array $questions_quality = array();
	private array $questions_extraction = array();
	private array $papers = array();
	private array $terms = array();
	private array $members = array();
	private array $quality_scores = array();
	private int|float|string|null $planning = null;
	private int|float|string|null $import = null;
	private int|float|string|null $selection = null;
	private int|float|string|null $quality = null;
	private int|float|string|null $extraction = null;
	private array $errors = array();

	/**
	 * Project constructor.
	 */
	public function __construct()
	{
	}

	/**
	 * @return array
	 */
	public function get_errors(): array
	{
		return $this->errors;
	}

	/**
	 * @param array $errors
	 * @return Project
	 */
	public function set_errors(mixed $errors): self
	{
		if (!is_array($errors)) {
			throw new InvalidArgumentException("Project Errors Invalid!");
		}
		$this->errors = $errors;
		return $this;
	}


	/**
	 * @return mixed
	 */
	public function get_planning(): int|float|string|null
	{
		return $this->planning;
	}

	/**
	 * @param mixed $planning
	 * @return Project
	 */
	public function set_planning(mixed $planning): self
	{
		$this->planning = $this->optionalProgress($planning, 'Planning');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_import(): int|float|string|null
	{
		return $this->import;
	}

	/**
	 * @param mixed $import
	 * @return Project
	 */
	public function set_import(mixed $import): self
	{
		$this->import = $this->optionalProgress($import, 'Import');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_selection(): int|float|string|null
	{
		return $this->selection;
	}

	/**
	 * @param mixed $selection
	 * @return Project
	 */
	public function set_selection(mixed $selection): self
	{
		$this->selection = $this->optionalProgress($selection, 'Selection');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_quality(): int|float|string|null
	{
		return $this->quality;
	}

	/**
	 * @param mixed $quality
	 * @return Project
	 */
	public function set_quality(mixed $quality): self
	{
		$this->quality = $this->optionalProgress($quality, 'Quality');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_extraction(): int|float|string|null
	{
		return $this->extraction;
	}

	/**
	 * @param mixed $extraction
	 * @return Project
	 */
	public function set_extraction(mixed $extraction): self
	{
		$this->extraction = $this->optionalProgress($extraction, 'Extraction');
		return $this;
	}

	/**
	 * Method to retrieve the project Id.
	 * @return Integer id
	 */
	public function get_id(): int|string|null
	{
		return $this->id;
	}

	/**
	 * Method to change the project Id.
	 * @param Integer $id
	 * @throws InvalidArgumentException
	 */
	public function set_id(mixed $id): self
	{
		if ((!is_int($id) && !is_string($id)) || (is_string($id) && trim($id) === '') || $id === 0) {
			throw  new  InvalidArgumentException("Project Id Invalid!");
		}
		$this->id = $id;

		return $this;
	}


	/**
	 * Method to retrieve the project title.
	 * @return String title
	 */
	public function get_title(): ?string
	{
		return $this->title;
	}

	/**
	 * Method to change the project title.
	 * @param String $title
	 * @throws InvalidArgumentException
	 */
	public function set_title(mixed $title): self
	{
		if (!is_string($title) || trim($title) === '') {
			throw  new  InvalidArgumentException("Project Title Invalid!");
		}
		$this->title = $title;

		return $this;
	}

	/**
	 * Method to retrieve the project description.
	 * @return String description
	 */
	public function get_description(): ?string
	{
		return $this->description;
	}

	/**
	 * Method to change the project description.
	 * @param String $description
	 * @throws InvalidArgumentException
	 */
	public function set_description(mixed $description): self
	{
		if (!is_string($description) || trim($description) === '') {
			throw  new  InvalidArgumentException("Project Description Invalid!");
		}
		$this->description = $description;

		return $this;
	}

	/**
	 * Method to retrieve the project objectives.
	 * @return String objectives
	 */
	public function get_objectives(): ?string
	{
		return $this->objectives;
	}

	/**
	 * Method to change the project objectives.
	 * @param String $objectives
	 * @throws InvalidArgumentException
	 */
	public function set_objectives(mixed $objectives): self
	{
		if (!is_string($objectives) || trim($objectives) === '') {
			throw  new  InvalidArgumentException("Project Objectives Invalid!");
		}
		$this->objectives = $objectives;

		return $this;
	}

	/**
	 * Method to retrieve the project created by.
	 * @return User created_by
	 */
	public function get_created_by(): ?string
	{
		return $this->created_by;
	}

	/**
	 * Method to change the project created by.
	 * @param User $created_by
	 * @throws InvalidArgumentException
	 */
	public function set_created_by(mixed $created_by): self
	{
		if (!is_string($created_by) || trim($created_by) === '') {
			throw  new  InvalidArgumentException("Project Created By Invalid!");
		}
		$this->created_by = $created_by;

		return $this;
	}

	/**
	 * Method to retrieve the project start date.
	 * @return DateTime start_date
	 */
	public function get_start_date(): ?string
	{
		return $this->start_date;
	}

	/**
	 * Method to change the project start date.
	 * @param DateTime $start_date
	 * @throws InvalidArgumentException
	 */
	public function set_start_date(mixed $start_date): self
	{
		$this->assert_valid_date($start_date, 'Start');
		if ($this->end_date !== null && $start_date > $this->end_date) {
			throw new InvalidArgumentException("Project Start Date Must Not Be After End Date!");
		}
		$this->start_date = $start_date;
		return $this;
	}

	/**
	 * Method to retrieve the project end date.
	 * @return DateTime end_date
	 */
	public function get_end_date(): ?string
	{
		return $this->end_date;
	}

	/**
	 * Method to change the project end date.
	 * @param DateTime $end_date
	 * @throws InvalidArgumentException
	 */
	public function set_end_date(mixed $end_date): self
	{
		$this->assert_valid_date($end_date, 'End');
		if ($this->start_date !== null && $end_date < $this->start_date) {
			throw new InvalidArgumentException("Project End Date Must Not Be Before Start Date!");
		}
		$this->end_date = $end_date;
		return $this;
	}

	private function assert_valid_date(mixed $date, string $label): void
	{
		if (
			!is_string($date)
			|| preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) !== 1
			|| ($parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date)) === false
			|| $parsed->format('Y-m-d') !== $date
		) {
			throw new InvalidArgumentException("Project {$label} Date Invalid!");
		}
	}

	/**
	 * Method to retrieve the project end date.
	 * @return DateTime has_date
	 */
	public function get_has_date(): ?bool
	{
		return $this->has_date;
	}

	/**
	 * Method to change the project has date.
	 * @param DateTime $has_date
	 * @throws InvalidArgumentException
	 */
	public function set_has_date(mixed $has_date): self
	{
		if (!is_bool($has_date)) {
			throw  new  InvalidArgumentException("Project Has Date Invalid!");
		}
		$this->has_date = $has_date;
		return $this;
	}

	/**
	 * Method to retrieve the project inclusion rule.
	 * @return Rule_Type inclusion_rule
	 */
	public function get_inclusion_rule(): ?string
	{
		return $this->inclusion_rule;
	}

	/**
	 * Method to change the project inclusion rule.
	 * @param Rule_Type $inclusion_rule
	 * @throws InvalidArgumentException
	 */
	public function set_inclusion_rule(mixed $inclusion_rule): self
	{
		if ($inclusion_rule !== null && !is_string($inclusion_rule)) {
			throw  new  InvalidArgumentException("Project Inclusion Rule Invalid!");
		}
		$this->inclusion_rule = $inclusion_rule;
		return $this;
	}

	/**
	 * Method to retrieve the project exclusion rule.
	 * @return Rule_Type exclusion_rule
	 */
	public function get_exclusion_rule(): ?string
	{
		return $this->exclusion_rule;
	}

	/**
	 * Method to change the project exclusion rule.
	 * @param Rule_Type $exclusion_rule
	 * @throws InvalidArgumentException
	 */
	public function set_exclusion_rule(mixed $exclusion_rule): self
	{
		if ($exclusion_rule !== null && !is_string($exclusion_rule)) {
			throw  new  InvalidArgumentException("Project Exclusion Rule Invalid!");
		}
		$this->exclusion_rule = $exclusion_rule;
		return $this;
	}

	/**
	 * Method to retrieve the project score min.
	 * @return QualityScore score_min
	 */
	public function get_score_min(): ?object
	{
		return $this->score_min;
	}

	/**
	 * Method to change the project score min.
	 * @param QualityScore $score_min
	 * @throws InvalidArgumentException
	 */
	public function set_score_min(mixed $score_min): self
	{
		if ($score_min !== null && !is_object($score_min)) {
			throw new InvalidArgumentException('Project Minimum Score Invalid!');
		}
		$this->score_min = $score_min;
		return $this;
	}

	/**
	 * Method to retrieve the project domains.
	 * @return array(String) domains
	 */
	public function get_domains(): array
	{
		return $this->domains;
	}

	/**
	 * Method to change the project domains.
	 * @param array(String) $domains
	 * @throws InvalidArgumentException
	 */
	public function set_domains(mixed $domains): self
	{
		$this->domains = $this->textCollection($domains, 'Project Domains');
		return $this;
	}

	/**
	 * Method to retrieve the project languages.
	 * @return array(String) languages
	 */
	public function get_languages(): array
	{
		return $this->languages;
	}

	/**
	 * Method to change the project languages.
	 * @param array(String) $languages
	 * @throws InvalidArgumentException
	 */
	public function set_languages(mixed $languages): self
	{
		$this->languages = $this->textCollection($languages, 'Project Languages');
		return $this;
	}

	/**
	 * Method to retrieve the project study types.
	 * @return array(String) study_types
	 */
	public function get_study_types(): array
	{
		return $this->study_types;
	}

	/**
	 * Method to change the project study types.
	 * @param array(String) $study_types
	 * @throws InvalidArgumentException
	 */
	public function set_study_types(mixed $study_types): self
	{
		$this->study_types = $this->textCollection($study_types, 'Project Study Types');
		return $this;
	}

	/**
	 * Method to retrieve the project keywords.
	 * @return array(String) keywords
	 */
	public function get_keywords(): array
	{
		return $this->keywords;
	}

	/**
	 * Method to change the project keywords.
	 * @param array(String) $keywords
	 * @throws InvalidArgumentException
	 */
	public function set_keywords(mixed $keywords): self
	{
		$this->keywords = $this->textCollection($keywords, 'Project Keywords');
		return $this;
	}

	/**
	 * Method to retrieve the project research questions.
	 * @return array(Research_Questions) research_questions
	 */
	public function get_research_questions(): array
	{
		return $this->research_questions;
	}

	/**
	 * Method to change the project research questions.
	 * @param array(Research_Questions) $research_questions
	 * @throws InvalidArgumentException
	 */
	public function set_research_questions(mixed $research_questions): self
	{
		if (!is_array($research_questions)) {
			throw  new  InvalidArgumentException("Project Keywords Invalid!");
		}
		$this->research_questions = $research_questions;
		return $this;
	}

	/**
	 * Method to retrieve the project databases.
	 * @return array(Database) databases
	 */
	public function get_databases(): array
	{
		return $this->databases;
	}

	/**
	 * Method to change the project databases.
	 * @param array(Database) $databases
	 * @throws InvalidArgumentException
	 */
	public function set_databases(mixed $databases): self
	{
		if (!is_array($databases)) {
			throw  new  InvalidArgumentException("Project Databases Invalid!");
		}
		$this->databases = $databases;
		return $this;
	}

	/**
	 * Method to retrieve the project search strings.
	 * @return array(SearchString) search_strings
	 */
	public function get_search_strings(): array
	{
		return $this->search_strings;
	}

	/**
	 * Method to change the project search strings.
	 * @param array(SearchString) $search_strings
	 * @throws InvalidArgumentException
	 */
	public function set_search_strings(mixed $search_strings): self
	{
		if (!is_array($search_strings)) {
			throw  new  InvalidArgumentException("Project Search Strings Invalid!");
		}
		$this->search_strings = $search_strings;
		return $this;
	}

	/**
	 * Method to retrieve the project search strategy.
	 * @return String search_strategy
	 */
	public function get_search_strategy(): ?string
	{
		return $this->search_strategy;
	}

	/**
	 * Method to change the project search strategy.
	 * @param String $search_strategy
	 * @throws InvalidArgumentException
	 */
	public function set_search_strategy(mixed $search_strategy): self
	{
		if ($search_strategy !== null && !is_string($search_strategy)) {
			throw  new  InvalidArgumentException("Project Search Strategy Invalid!");
		}
		$this->search_strategy = $search_strategy;
		return $this;
	}

	/**
	 * Method to retrieve the project criteria inclusion.
	 * @return array(InclusionCriteria) inclusion_criteria
	 */
	public function get_inclusion_criteria(): array
	{
		return $this->inclusion_criteria;
	}

	/**
	 * Method to change the project criteria inclusion.
	 * @param array(InclusionCriteria) $inclusion_criteria
	 * @throws InvalidArgumentException
	 */
	public function set_inclusion_criteria(mixed $inclusion_criteria): self
	{
		if (!is_array($inclusion_criteria)) {
			throw  new  InvalidArgumentException("Project Inclusion Criteria Invalid!");
		}
		$this->inclusion_criteria = $inclusion_criteria;
		return $this;
	}

	/**
	 * Method to retrieve the project criteria exclusion.
	 * @return array(ExclusionCriteria) exclusion_criteria
	 */
	public function get_exclusion_criteria(): array
	{
		return $this->exclusion_criteria;
	}

	/**
	 * Method to change the project criteria exclusion.
	 * @param array(ExclusionCriteria) $exclusion_criteria
	 * @throws InvalidArgumentException
	 */
	public function set_exclusion_criteria(mixed $exclusion_criteria): self
	{
		if (!is_array($exclusion_criteria)) {
			throw  new  InvalidArgumentException("Project Exclusion Criteria Invalid!");
		}
		$this->exclusion_criteria = $exclusion_criteria;
		return $this;
	}

	/**
	 * Method to retrieve the project questions quality.
	 * @return array(Questions_Quality) questions_quality
	 */
	public function get_questions_quality(): array
	{
		return $this->questions_quality;
	}

	/**
	 * Method to change the project questions quality.
	 * @param array(Questions_Quality) $questions_quality
	 * @throws InvalidArgumentException
	 */
	public function set_questions_quality(mixed $questions_quality): self
	{
		if (!is_array($questions_quality)) {
			throw  new  InvalidArgumentException("Project Questions Quality Invalid!");
		}
		$this->questions_quality = $questions_quality;
		return $this;
	}

	/**
	 * Method to retrieve the project questions extraction.
	 * @return array(Questions_extraction) questions_extraction
	 */
	public function get_questions_extraction(): array
	{
		return $this->questions_extraction;
	}

	/**
	 * Method to change the project questions extraction.
	 * @param array(Questions_extraction) $questions_extraction
	 * @throws InvalidArgumentException
	 */
	public function set_questions_extraction(mixed $questions_extraction): self
	{
		if (!is_array($questions_extraction)) {
			throw  new  InvalidArgumentException("Project Questions extraction Invalid!");
		}
		$this->questions_extraction = $questions_extraction;
		return $this;
	}

	/**
	 * Method to retrieve the project papers.
	 * @return array(Paper) papers
	 */
	public function get_papers(): array
	{
		return $this->papers;
	}

	/**
	 * Method to change the project papers.
	 * @param array(Paper) $papers
	 * @throws InvalidArgumentException
	 */
	public function set_papers(mixed $papers): self
	{
		if (!is_array($papers)) {
			throw  new  InvalidArgumentException("Project Papers Invalid!");
		}
		$this->papers = $papers;
		return $this;
	}

	/**
	 * Method to retrieve the project terms.
	 * @return array(Term) terms
	 */
	public function get_terms(): array
	{
		return $this->terms;
	}

	/**
	 * Method to change the project terms.
	 * @param array(Term) $terms
	 * @throws InvalidArgumentException
	 */
	public function set_terms(mixed $terms): self
	{
		if (!is_array($terms)) {
			throw  new  InvalidArgumentException("Project Terms Invalid!");
		}
		$this->terms = $terms;
		return $this;
	}

	/**
	 * Method to retrieve the project members.
	 * @return array(User) members
	 */
	public function get_members(): array
	{
		return $this->members;
	}

	/**
	 * Method to change the project members.
	 * @param array(User) $members
	 * @throws InvalidArgumentException
	 */
	public function set_members(mixed $members): self
	{
		if (!is_array($members)) {
			throw  new  InvalidArgumentException("Project Members Invalid!");
		}

		$this->members = $members;
		return $this;
	}

	/**
	 * Method to retrieve the project quality scores.
	 * @return array(QualityScore) quality_scores
	 */
	public function get_quality_scores(): array
	{
		return $this->quality_scores;
	}

	/**
	 * Method to change the project quality scores.
	 * @param array(QualityScore) $quality_scores
	 * @throws InvalidArgumentException
	 */
	public function set_quality_scores(mixed $quality_scores): self
	{
		if (!is_array($quality_scores)) {
			throw  new  InvalidArgumentException("Quality Scores Invalid!");
		}
		$this->quality_scores = $quality_scores;
		return $this;
	}

	/** @return array<int|string, string> */
	private function textCollection(mixed $values, string $field): array
	{
		if (!is_array($values)) {
			throw new InvalidArgumentException($field . ' Invalid!');
		}

		foreach ($values as $value) {
			if (!is_string($value) || trim($value) === '') {
				throw new InvalidArgumentException($field . ' contains an invalid value.');
			}
		}

		return $values;
	}

	private function optionalProgress(mixed $value, string $field): int|float|string|null
	{
		if ($value !== null && !is_int($value) && !is_float($value) && !is_string($value)) {
			throw new InvalidArgumentException('Project ' . $field . ' Progress Invalid!');
		}

		return $value;
	}

}
