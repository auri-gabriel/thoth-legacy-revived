<?php

declare(strict_types=1);

require_once __DIR__ . '/UserIdentity.php';

final class CodeIgniterUserIdentity implements UserIdentity
{
	public function __construct(private object $user)
	{
	}

	public function getId(): ?int
	{
		$id = $this->user->get_id();

		return $id === null ? null : (int) $id;
	}

	public function getName(): string
	{
		return (string) $this->user->get_name();
	}

	public function getEmail(): string
	{
		return (string) $this->user->get_email();
	}
}
