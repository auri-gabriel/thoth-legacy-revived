<?php

declare(strict_types=1);

/**
 * Result of evaluating a paper's configured selection criteria.
 */
final class SelectionEvaluation
{
	public function __construct(
		private SelectionStatus $status,
		private bool $changed
	) {
	}

	public function status(): SelectionStatus
	{
		return $this->status;
	}

	public function changed(): bool
	{
		return $this->changed;
	}
}
