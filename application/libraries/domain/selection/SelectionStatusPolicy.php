<?php

declare(strict_types=1);

/**
 * Applies the study-selection criteria policy without infrastructure dependencies.
 */
final class SelectionStatusPolicy
{
	/**
	 * @param array<int, object> $inclusionCriteria
	 * @param array<int, object> $exclusionCriteria
	 * @param array{inclusion: array<int, object>, exclusion: array<int, object>} $evaluatedCriteria
	 */
	public function evaluate(
		array $inclusionCriteria,
		array $exclusionCriteria,
		array $evaluatedCriteria,
		SelectionRule $inclusionRule,
		SelectionRule $exclusionRule,
		SelectionStatus $currentStatus
	): SelectionEvaluation {
		if ($currentStatus->isProtected()) {
			return new SelectionEvaluation($currentStatus, false);
		}

		$exclusionMatches = $this->matchesRule(
			$exclusionRule,
			$exclusionCriteria,
			$evaluatedCriteria['exclusion']
		);
		$inclusionMatches = $this->matchesRule(
			$inclusionRule,
			$inclusionCriteria,
			$evaluatedCriteria['inclusion']
		);

		$nextStatus = SelectionStatus::UNCLASSIFIED;
		if ($exclusionMatches) {
			$nextStatus = SelectionStatus::REJECTED;
		} elseif ($inclusionMatches) {
			$nextStatus = SelectionStatus::ACCEPTED;
		}

		$resolvedStatus = SelectionStatus::fromPersisted($nextStatus);

		return new SelectionEvaluation($resolvedStatus, !$resolvedStatus->equals($currentStatus));
	}

	/**
	 * @param array<int, object> $criteria
	 * @param array<int, object> $evaluated
	 */
	private function matchesRule(SelectionRule $rule, array $criteria, array $evaluated): bool
	{
		$matched = $this->matchedCriteriaCount($criteria, $evaluated);

		return match ($rule->name()) {
			SelectionRule::ALL => count($criteria) === $matched && count($criteria) === count($evaluated),
			SelectionRule::AT_LEAST => $this->matchesPreSelectedCriteria($criteria, $evaluated),
			SelectionRule::ANY => $matched > 0,
		};
	}

	/**
	 * @param array<int, object> $criteria
	 * @param array<int, object> $evaluated
	 */
	private function matchedCriteriaCount(array $criteria, array $evaluated): int
	{
		$matched = 0;
		foreach ($criteria as $criterion) {
			foreach ($evaluated as $selectedCriterion) {
				if ($criterion->get_id() == $selectedCriterion->get_id()) {
					$matched++;
					break;
				}
			}
		}

		return $matched;
	}

	/**
	 * @param array<int, object> $criteria
	 * @param array<int, object> $evaluated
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
			if ($this->matchedCriteriaCount(array($criterion), $evaluated) > 0) {
				$matched++;
			}
		}

		return $required === $matched;
	}
}
