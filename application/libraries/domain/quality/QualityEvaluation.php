<?php

declare(strict_types=1);

/**
 * Result of a paper-level quality evaluation.
 */
final class QualityEvaluation
{
	public function __construct(
		private float $score,
		private QualityStatus $status
	) {
	}

	public function score(): float
	{
		return $this->score;
	}

	public function status(): QualityStatus
	{
		return $this->status;
	}
}
