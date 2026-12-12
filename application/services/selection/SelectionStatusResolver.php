<?php

declare(strict_types=1);

/**
* Resolves the paper-level selection status from evaluated criteria.
*/
final class SelectionStatusResolver
{
	public const ACCEPTED = 1;
	public const REJECTED = 2;
	public const UNCLASSIFIED = 3;
	public const DUPLICATE = 4;
	public const REMOVED = 5;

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
		$inclusion = $this->matchesRule($inclusionRule, $inclusionCriteria, $evaluatedCriteria['inclusion']);
		$exclusion = $this->matchesRule($exclusionRule, $exclusionCriteria, $evaluatedCriteria['exclusion']);
		$data = array('status' => $oldStatus, 'change' => false);
		$oldStatusValue = (int) $oldStatus;

		if ($oldStatusValue === self::DUPLICATE || $oldStatusValue === self::REMOVED) {
			return $data;
		}

		$nextStatus = self::UNCLASSIFIED;
		if ($exclusion) {
			$nextStatus = self::REJECTED;
		} elseif ($inclusion) {
			$nextStatus = self::ACCEPTED;
		}

		if ($oldStatusValue !== $nextStatus) {
			$data['status'] = $nextStatus;
			$data['change'] = true;
		}

		return $data;
	}

	/**
	* @param array<int, SelectionCriterion> $criteria
	* @param array<int, SelectionCriterion> $evaluated
	*/
	private function matchesRule(string $rule, array $criteria, array $evaluated): bool
	{
		return match ($rule) {
			'All' => count($criteria) === count($evaluated),
			'At Least' => $this->matchesPreSelectedCriteria($criteria, $evaluated),
			'Any' => count($evaluated) > 0,
			default => false,
		};
	}

	/**
	* @param array<int, SelectionCriterion> $criteria
	* @param array<int, SelectionCriterion> $evaluated
	*/
	private function matchesPreSelectedCriteria(array $criteria, array $evaluated): bool
	{
		$required = 0;
		$matched = 0;

		foreach ($criteria as $criterion) {
			if (!$criterion->get_pre_selected()) {
				continue;
			}

			$required++;
			foreach ($evaluated as $selectedCriterion) {
				if ($criterion->get_id() == $selectedCriterion->get_id()) {
					$matched++;
				}
			}
		}

		return $required === $matched;
	}
}
