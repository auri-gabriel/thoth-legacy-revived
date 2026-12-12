<?php

declare(strict_types=1);

/**
* Represents a safe failure from an application operation.
*/
final class ApplicationError extends RuntimeException
{
	public const VALIDATION = 'validation';
	public const AUTHORIZATION = 'authorization';
	public const NOT_FOUND = 'not_found';
	public const CONFLICT = 'conflict';
	public const INFRASTRUCTURE = 'infrastructure';

	/**
	* @param array<string, scalar|null> $context
	*/
	public function __construct(
		private string $category,
		string $message,
		private array $context = array()
	) {
		parent::__construct($message);
	}

	public function category(): string
	{
		return $this->category;
	}

	/**
	* @return array<string, scalar|null>
	*/
	public function context(): array
	{
		return $this->context;
	}

	/** @param array<string, scalar|null> $context */
	public static function validation(string $message, array $context = array()): self
	{
		return new self(self::VALIDATION, $message, $context);
	}

	/** @param array<string, scalar|null> $context */
	public static function infrastructure(string $message, array $context = array()): self
	{
		return new self(self::INFRASTRUCTURE, $message, $context);
	}
}
