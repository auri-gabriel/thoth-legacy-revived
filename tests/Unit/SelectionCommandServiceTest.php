<?php

declare(strict_types=1);

final class SelectionCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testServiceDelegatesSelectionCommands(): void
	{
		$gateway = new class implements SelectionCommandGateway {
			public array $calls = array();

			public function editStatus($paperId, $status, $projectId): void
			{
				$this->calls[] = array('status', $paperId, $status, $projectId);
			}

			public function editStatusForPapers(array $paperIds, $status, $projectId): void
			{
				$this->calls[] = array('statuses', $paperIds, $status, $projectId);
			}

			public function resolveConflict($paperId, $status, $projectId): void
			{
				$this->calls[] = array('conflict', $paperId, $status, $projectId);
			}

			public function updateNote($paperId, $note, $projectId): void
			{
				$this->calls[] = array('note', $paperId, $note, $projectId);
			}
		};
		$service = new SelectionCommandService($gateway);

		$service->editStatus(1, 2, 3);
		$service->editStatusForPapers(array(1, 2), 1, 3);
		$service->resolveConflict(1, 1, 3);
		$service->updateNote(1, 'note', 3);

		self::assertSame(
			array(
				array('status', 1, 2, 3),
				array('statuses', array(1, 2), 1, 3),
				array('conflict', 1, 1, 3),
				array('note', 1, 'note', 3),
			),
			$gateway->calls
		);
	}

	public function testEditStatusRejectsUnsupportedStatusBeforePersistence(): void
	{
		$gateway = new class implements SelectionCommandGateway {
			public bool $called = false;
			public function editStatus($paperId, $status, $projectId): void { $this->called = true; }
			public function editStatusForPapers(array $paperIds, $status, $projectId): void {}
			public function resolveConflict($paperId, $status, $projectId): void {}
			public function updateNote($paperId, $note, $projectId): void {}
		};

		$this->expectException(SelectionDomainException::class);

		try {
			(new SelectionCommandService($gateway))->editStatus(1, 99, 3);
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
