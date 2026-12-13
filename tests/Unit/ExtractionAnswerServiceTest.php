<?php

declare(strict_types=1);

final class ExtractionAnswerServiceTest extends PHPUnit\Framework\TestCase
{
	public function testServiceDelegatesAllAnswerCommands(): void
	{
		$gateway = new class implements ExtractionAnswerGateway {
			public array $calls = array();

			public function editText($paperNumber, $questionId, $text, $oldStatus, $projectId): array
			{
				$this->calls[] = array('text', $paperNumber, $questionId, $text, $oldStatus, $projectId);
				return array('change' => true);
			}

			public function editOption($paperNumber, $questionId, $option, $oldStatus, $projectId): array
			{
				$this->calls[] = array('option', $paperNumber, $questionId, $option, $oldStatus, $projectId);
				return array('change' => false);
			}

			public function editCheck($paperNumber, $questionId, $option, $oldStatus, $projectId): array
			{
				$this->calls[] = array('check', $paperNumber, $questionId, $option, $oldStatus, $projectId);
				return array('change' => true);
			}
		};
		$service = new ExtractionAnswerService($gateway);

		self::assertSame(array('change' => true), $service->editText(1, 2, 'answer', 2, 3));
		self::assertSame(array('change' => false), $service->editOption(1, 2, 'Yes', 1, 3));
		self::assertSame(array('change' => true), $service->editCheck(1, 2, 'Yes', 1, 3));
		self::assertSame(
			array(
				array('text', 1, 2, 'answer', 2, 3),
				array('option', 1, 2, 'Yes', 1, 3),
				array('check', 1, 2, 'Yes', 1, 3),
			),
			$gateway->calls
		);
	}

	public function testServiceRejectsUnsupportedPreviousStatusBeforePersistence(): void
	{
		$gateway = new class implements ExtractionAnswerGateway {
			public bool $called = false;
			public function editText($paperNumber, $questionId, $text, $oldStatus, $projectId): array { $this->called = true; return array(); }
			public function editOption($paperNumber, $questionId, $option, $oldStatus, $projectId): array { return array(); }
			public function editCheck($paperNumber, $questionId, $option, $oldStatus, $projectId): array { return array(); }
		};

		$this->expectException(ExtractionDomainException::class);

		try {
			(new ExtractionAnswerService($gateway))->editText(1, 2, 'answer', 99, 3);
		} finally {
			self::assertFalse($gateway->called);
		}
	}
}
