<?php

declare(strict_types=1);

/**
 * Planning data required by the project protocol copy use case.
 */
interface ProjectProtocolSource
{
	/** @return array<int, mixed> */
	public function getDomains(): array;
	/** @return array<int, mixed> */
	public function getLanguages(): array;
	/** @return array<int, mixed> */
	public function getStudyTypes(): array;
	/** @return array<int, mixed> */
	public function getKeywords(): array;
	public function getStartDate(): ?string;
	public function getEndDate(): ?string;

	/** @return Research_Question[] */
	public function getResearchQuestions(): array;

	/** @return Database[] */
	public function getDatabases(): array;

	/** @return Term[] */
	public function getTerms(): array;

	/** @return Search_String[] */
	public function getSearchStrings(): array;

	public function getSearchStrategy(): string;
	public function getInclusionRule(): string;
	public function getExclusionRule(): string;

	/** @return Inclusion_Criteria[] */
	public function getInclusionCriteria(): array;

	/** @return Exclusion_Criteria[] */
	public function getExclusionCriteria(): array;

	/** @return Quality_Score[] */
	public function getQualityScores(): array;

	public function getMinimumQualityScore(): object;

	/** @return Question_Quality[] */
	public function getQualityQuestions(): array;

	/** @return Question_Extraction[] */
	public function getExtractionQuestions(): array;
}
