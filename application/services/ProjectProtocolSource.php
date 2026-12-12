<?php

declare(strict_types=1);

/**
 * Planning data required by the project protocol copy use case.
 */
interface ProjectProtocolSource
{
	public function getDomains(): array;
	public function getLanguages(): array;
	public function getStudyTypes(): array;
	public function getKeywords(): array;
	public function getStartDate(): ?string;
	public function getEndDate(): ?string;

	/** @return object[] */
	public function getResearchQuestions(): array;

	/** @return object[] */
	public function getDatabases(): array;

	/** @return object[] */
	public function getTerms(): array;

	/** @return object[] */
	public function getSearchStrings(): array;

	public function getSearchStrategy(): string;
	public function getInclusionRule(): string;
	public function getExclusionRule(): string;

	/** @return object[] */
	public function getInclusionCriteria(): array;

	/** @return object[] */
	public function getExclusionCriteria(): array;

	/** @return object[] */
	public function getQualityScores(): array;

	public function getMinimumQualityScore(): object;

	/** @return object[] */
	public function getQualityQuestions(): array;

	/** @return object[] */
	public function getExtractionQuestions(): array;
}
