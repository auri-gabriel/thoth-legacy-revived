<?php

declare(strict_types=1);

/**
 * Immutable status for extraction completion evaluation.
 */
final class ExtractionCompletionStatus
{
	public const ACCEPTED = 1;
	public const REJECTED = 2;

	private function __construct(private int $value)
	{
	}

	public static function fromPersisted(int|string $value): self
	{
		if (is_string($value) && preg_match('/^[12]$/D', $value) !== 1) {
			throw new ExtractionDomainException('Unsupported extraction completion status.');
		}

		$persistedValue = (int) $value;
		if (!in_array($persistedValue, array(self::ACCEPTED, self::REJECTED), true)) {
			throw new ExtractionDomainException('Unsupported extraction completion status.');
		}

		return new self($persistedValue);
	}

	public function value(): int
	{
		return $this->value;
	}
}
