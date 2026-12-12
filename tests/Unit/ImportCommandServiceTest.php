<?php

declare(strict_types=1);

final class ImportCommandServiceTest extends PHPUnit\Framework\TestCase
{
	public function testImportCommandsDelegateReturnDeletedPapersAndRecordActivity(): void
	{
		$gateway = new class implements ImportCommandGateway {
			public array $calls = array();
			public function uploadBibliography(mixed $papers, mixed $database, mixed $name, int $projectId): void { $this->calls[] = 'upload'; }
			public function deleteBibliography(mixed $database, mixed $name, int $projectId): mixed { $this->calls[] = 'delete'; return array('paper'); }
		};
		$activities = array();
		$activity = new class($activities) implements ActivityLogWriter {
			public function __construct(private array &$activities) {}
			public function record(string $activity, int $module, ?int $projectId): void { $this->activities[] = array($activity, $module, $projectId); }
		};
		$service = new ImportCommandService($gateway, $activity);

		$service->uploadBibliography(array('a', 'b'), 'Scopus', 'file.bib', 42);
		self::assertSame(array('paper'), $service->deleteBibliography('Scopus', 'file.bib', 42));

		self::assertSame(array('upload', 'delete'), $gateway->calls);
		self::assertSame(
			array(
				array('Added 2 papers at Scopus for file file.bib', 3, 42),
				array('Delete papers at Scopus for file file.bib', 3, 42),
			),
			$activities
		);
	}
}
