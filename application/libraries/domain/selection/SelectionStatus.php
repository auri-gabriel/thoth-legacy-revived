<?php

declare(strict_types=1);

/**
 * Immutable study-selection status backed by the persisted status value.
 */
final class SelectionStatus
{
	public const ACCEPTED = 1;
	public const REJECTED = 2;
	public const UNCLASSIFIED = 3;
	public const DUPLICATE = 4;
	public const REMOVED = 5;

	private const NAMES = array(
		self::ACCEPTED => 'Accepted',
		self::REJECTED => 'Rejected',
		self::UNCLASSIFIED => 'Unclassified',
		self::DUPLICATE => 'Duplicate',
		self::REMOVED => 'Removed',
	);

	private function __construct(private int $value)
	{
	}

	public static function fromPersisted(int|string $value): self
	{
		if (is_string($value) && (preg_match('/^\d+$/D', $value) !== 1)) {
			throw new SelectionDomainException('Selection status must be an integer.');
		}

		$persistedValue = (int) $value;
		if (!array_key_exists($persistedValue, self::NAMES)) {
			throw new SelectionDomainException('Unsupported selection status.');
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

	public function isProtected(): bool
	{
		return in_array($this->value, array(self::DUPLICATE, self::REMOVED), true);
	}

	public function equals(self $other): bool
	{
		return $this->value === $other->value;
	}
}
