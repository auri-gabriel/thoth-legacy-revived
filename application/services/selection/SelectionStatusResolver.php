<?php

declare(strict_types=1);

require_once __DIR__ . '/../../libraries/domain/selection/SelectionDomainException.php';
require_once __DIR__ . '/../../libraries/domain/selection/SelectionStatus.php';
require_once __DIR__ . '/../../libraries/domain/selection/SelectionRule.php';
require_once __DIR__ . '/../../libraries/domain/selection/SelectionEvaluation.php';
require_once __DIR__ . '/../../libraries/domain/selection/SelectionStatusPolicy.php';

/**
* Resolves the paper-level selection status from evaluated criteria.
*/
final class SelectionStatusResolver
{
	public const ACCEPTED = SelectionStatus::ACCEPTED;
	public const REJECTED = SelectionStatus::REJECTED;
	public const UNCLASSIFIED = SelectionStatus::UNCLASSIFIED;
	public const DUPLICATE = SelectionStatus::DUPLICATE;
	public const REMOVED = SelectionStatus::REMOVED;

	public function __construct(private ?SelectionStatusPolicy $policy = null)
	{
		$this->policy ??= new SelectionStatusPolicy();
	}

	/**
	* @param array<int, SelectionCriterion> $inclusionCriteria
	* @param array<int, SelectionCriterion> $exclusionCriteria
	* @param array{inclusion: array<int, SelectionCriterion>, exclusion: array<int, SelectionCriterion>} $evaluatedCriteria
	* @return array{status: int|string, change: bool}
	*/
	public function resolve(
		array $inclusionCriteria,
		array $exclusionCriteria,
		array $evaluatedCriteria,
		string $inclusionRule,
		string $exclusionRule,
		int|string $oldStatus
	): array {
		$currentStatus = SelectionStatus::fromPersisted($oldStatus);
		$evaluation = $this->policy->evaluate(
			$inclusionCriteria,
			$exclusionCriteria,
			$evaluatedCriteria,
			SelectionRule::fromName($inclusionRule),
			SelectionRule::fromName($exclusionRule),
			$currentStatus
		);

		return array(
			'status' => $evaluation->changed() ? $evaluation->status()->value() : $oldStatus,
			'change' => $evaluation->changed(),
		);
	}
}
