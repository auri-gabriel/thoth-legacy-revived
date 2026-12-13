<?php

declare(strict_types=1);

/**
 * Immutable paper-level quality status backed by the persisted value.
 */
final class QualityStatus
{
	public const ACCEPTED = 1;
	public const REJECTED = 2;
	public const UNCLASSIFIED = 3;

	private const NAMES = array(
		self::ACCEPTED => 'Accepted',
		self::REJECTED => 'Rejected',
		self::UNCLASSIFIED => 'Unclassified',
	);

	private function __construct(private int $value)
	{
	}

	public static function fromPersisted(int|string $value): self
	{
		if (is_string($value) && preg_match('/^\d+$/D', $value) !== 1) {
			throw new QualityDomainException('Quality status must be an integer.');
		}

		$persistedValue = (int) $value;
		if (!array_key_exists($persistedValue, self::NAMES)) {
			throw new QualityDomainException('Unsupported quality status.');
		}

		return new self($persistedValue);
	}

	public function value(): int
	{
		return $this->value;
	}

	public function name(): string
	{
		return self::NAMES[$this->value];
	}
}
