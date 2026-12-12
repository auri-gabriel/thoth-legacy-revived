<?php

declare(strict_types=1);

require_once __DIR__ . '/SelectionEvaluationGateway.php';
require_once __DIR__ . '/SelectionStatusResolver.php';

final class SelectionEvaluationService
{
	public function __construct(
		private SelectionEvaluationGateway $gateway,
		private SelectionStatusResolver $statusResolver
	) {
	}

	/**
	* @return array{status: int|string, change: bool}
	*/
	public function evaluate(
		int|string $paperId,
		int|string $criteriaId,
		int|string $projectId,
		bool $selected,
		int|string $oldStatus
	): array {
		if ($selected) {
			$this->gateway->selectCriteria($paperId, $criteriaId, $projectId);
		} else {
			$this->gateway->deselectCriteria($paperId, $criteriaId, $projectId);
		}

		$result = $this->statusResolver->resolve(
			$this->gateway->getCriteria($projectId, 'Inclusion'),
			$this->gateway->getCriteria($projectId, 'Exclusion'),
			$this->gateway->getEvaluationCriteria($paperId, $projectId),
			$this->gateway->getInclusionRule($projectId),
			$this->gateway->getExclusionRule($projectId),
			$oldStatus
		);

		if ($result['change']) {
			$this->gateway->editStatusSelection($paperId, $result['status'], $projectId);
		}

		return $result;
	}
}
