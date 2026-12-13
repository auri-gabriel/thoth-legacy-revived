<?php

declare(strict_types=1);

/**
 * Immutable rule used to evaluate configured selection criteria.
 */
final class SelectionRule
{
	public const ALL = 'All';
	public const AT_LEAST = 'At Least';
	public const ANY = 'Any';

	private const SUPPORTED_RULES = array(
		self::ALL,
		self::AT_LEAST,
		self::ANY,
	);

	private function __construct(private string $name)
	{
	}

	public static function fromName(string $name): self
	{
		if (!in_array($name, self::SUPPORTED_RULES, true)) {
			throw new SelectionDomainException('Unsupported selection rule.');
		}

		return new self($name);
	}

	public function name(): string
	{
		return $this->name;
	}
}
