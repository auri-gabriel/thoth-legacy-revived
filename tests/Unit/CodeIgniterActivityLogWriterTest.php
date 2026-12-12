<?php

declare(strict_types=1);

final class CodeIgniterActivityLogWriterTest extends PHPUnit\Framework\TestCase
{
	public function testWriterDelegatesActivityRecord(): void
	{
		$model = new class {
			public array $record = array();

			public function insert_log($activity, $module, $projectId): void
			{
				$this->record = array($activity, $module, $projectId);
			}
		};

		(new CodeIgniterActivityLogWriter($model))->record('Updated study', 3, 9);

		self::assertSame(array('Updated study', 3, 9), $model->record);
	}
}
