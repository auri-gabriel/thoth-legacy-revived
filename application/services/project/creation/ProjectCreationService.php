<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/CreateProjectInput.php';
require_once __DIR__ . '/ProjectCreationGateway.php';
require_once __DIR__ . '/../protocol/ProjectProtocolService.php';
require_once __DIR__ . '/../protocol/ProjectProtocolCopier.php';
require_once __DIR__ . '/../../shared/TransactionRunner.php';

final class ProjectCreationService
{
	public function __construct(
		private ProjectCreationGateway $projectGateway,
		private ProjectProtocolCopier $protocolService,
		private ActivityLogWriter $activityLog,
		private TransactionRunner $transaction
	) {
	}

	public function create(CreateProjectInput $input, string $email): int
	{
		return $this->transaction->run(fn (): int => $this->createWithinTransaction($input, $email));
	}

	private function createWithinTransaction(CreateProjectInput $input, string $email): int
	{
		$projectId = $this->projectGateway->createProject(
			$input->title,
			$input->description,
			$input->objectives,
			$email
		);

		if ($input->protocolProjectId !== null) {
			$this->protocolService->copy($input->protocolProjectId, $projectId);
		}

		$this->activityLog->record('Created the project ' . $input->title, 1, $projectId);

		return $projectId;
	}
}
