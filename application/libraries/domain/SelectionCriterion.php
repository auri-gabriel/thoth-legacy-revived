<?php

declare(strict_types=1);

/**
 * Provides the criterion data required by selection status evaluation.
 */
interface SelectionCriterion
{
	public function get_id(): int|string;

	public function get_pre_selected(): bool;
}
