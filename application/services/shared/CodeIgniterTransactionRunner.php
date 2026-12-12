<?php

declare(strict_types=1);

require_once __DIR__ . '/ApplicationError.php';
require_once __DIR__ . '/TransactionRunner.php';

final class CodeIgniterTransactionRunner implements TransactionRunner
{
	public function __construct(private object $database)
	{
	}

	public function run(callable $operation): mixed
	{
		$this->database->trans_begin();

		try {
			$result = $operation();

			if (!$this->database->trans_status()) {
				$this->database->trans_rollback();
				throw ApplicationError::infrastructure('The project operation could not be completed.');
			}

			$this->database->trans_commit();

			return $result;
		} catch (Throwable $error) {
			$this->database->trans_rollback();
			throw $error;
		}
	}
}
