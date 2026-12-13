<?php

declare(strict_types=1);

final class QualityCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testServiceDelegatesQualityCommands(): void
	{
		$gateway = new class implements QualityCommandGateway {
			public array $calls = array();

			public function editStatus($paperId, $status, $projectId): void
			{
				$this->calls[] = array('status', $paperId, $status, $projectId);
			}

			public function updateNote($paperId, $note, $projectId): void
			{
				$this->calls[] = array('note', $paperId, $note, $projectId);
			}

			public function resolveConflict($paperId, $status, $projectId): void
			{
				$this->calls[] = array('conflict', $paperId, $status, $projectId);
			}
		};
		$service = new QualityCommandService($gateway);

		$service->editStatus(1, 2, 3);
		$service->updateNote(1, 'note', 3);
		$service->resolveConflict(1, 1, 3);

		self::assertSame(
			array(
				array('status', 1, 2, 3),
				array('note', 1, 'note', 3),
				array('conflict', 1, 1, 3),
			),
			$gateway->calls
		);
	}

	public function testEditStatusRejectsUnsupportedStatusBeforePersistence(): void
	{
		$gateway = new class implements QualityCommandGateway {
			public bool $called = false;
			public function editStatus($paperId, $status, $projectId): void { $this->called = true; }
			public function updateNote($paperId, $note, $projectId): void {}
			public function resolveConflict($paperId, $status, $projectId): void {}
		};

		$this->expectException(QualityDomainException::class);

		try {
			(new QualityCommandService($gateway))->editStatus(1, 99, 3);
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
