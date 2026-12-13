<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ActivityLogWriter.php';
require_once __DIR__ . '/ImportCommandGateway.php';
require_once __DIR__ . '/../../../libraries/domain/Database.php';

final class ImportCommandService
{
	public function __construct(
		private ImportCommandGateway $gateway,
		private ActivityLogWriter $activityLog
	) {
	}

	public function uploadBibliography(mixed $papers, mixed $database, mixed $name, int $projectId): void
	{
		$this->validateBibliography($papers, $database, $name);
		$this->gateway->uploadBibliography($papers, $database, $name, $projectId);
		$this->activityLog->record('Added ' . sizeof($papers) . ' papers at ' . $database . ' for file ' . $name, 3, $projectId);
	}

	public function deleteBibliography(mixed $database, mixed $name, int $projectId): mixed
	{
		$this->validateDatabase($database);
		$this->validateText($name, 'Bibliography name');
		$papers = $this->gateway->deleteBibliography($database, $name, $projectId);
		$this->activityLog->record('Delete papers at ' . $database . ' for file ' . $name, 3, $projectId);

		return $papers;
	}

	private function validateBibliography(mixed $papers, mixed $database, mixed $name): void
	{
		if (!is_array($papers)) {
			throw new InvalidArgumentException('Bibliography papers are invalid.');
		}

		foreach ($papers as $paper) {
			if (!is_array($paper)) {
				throw new InvalidArgumentException('Bibliography paper record is invalid.');
			}

			if (isset($paper['Fields']) && !is_array($paper['Fields'])) {
				throw new InvalidArgumentException('Bibliography paper fields are invalid.');
			}
		}

		$this->validateDatabase($database);
		$this->validateText($name, 'Bibliography name');
	}

	private function validateDatabase(mixed $database): void
	{
		(new Database())->set_name($database);
	}

	private function validateText(mixed $value, string $field): void
	{
		if (!is_string($value) || trim($value) === '') {
			throw new InvalidArgumentException($field . ' is invalid.');
		}
	}
}
