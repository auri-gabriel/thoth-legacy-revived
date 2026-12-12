<?php

declare(strict_types=1);

require_once __DIR__ . '/DatabaseAvailabilityProbe.php';

final class CodeIgniterDatabaseAvailabilityProbe implements DatabaseAvailabilityProbe
{
	public function __construct(private object $database)
	{
	}

	public function isAvailable(): bool
	{
		try {
			return $this->database->simple_query('SELECT 1') !== false;
		} catch (Throwable $exception) {
			return false;
		}
	}
}
