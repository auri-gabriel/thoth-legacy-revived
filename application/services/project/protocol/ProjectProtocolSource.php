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

	/** @return ResearchQuestion[] */
	public function getResearchQuestions(): array;

	/** @return Database[] */
	public function getDatabases(): array;

	/** @return Term[] */
	public function getTerms(): array;

	/** @return SearchString[] */
	public function getSearchStrings(): array;

	public function getSearchStrategy(): string;
	public function getInclusionRule(): string;
	public function getExclusionRule(): string;

	/** @return InclusionCriteria[] */
	public function getInclusionCriteria(): array;

	/** @return ExclusionCriteria[] */
	public function getExclusionCriteria(): array;

	/** @return QualityScore[] */
	public function getQualityScores(): array;

	public function getMinimumQualityScore(): object;

	/** @return QuestionQuality[] */
	public function getQualityQuestions(): array;

	/** @return QuestionExtraction[] */
	public function getExtractionQuestions(): array;
}
