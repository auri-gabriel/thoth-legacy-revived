<?php

declare(strict_types=1);

interface UserIdentity
{
	public function getId(): ?int;

	public function getName(): string;

	public function getEmail(): string;
}
