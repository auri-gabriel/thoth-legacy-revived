<?php

declare(strict_types=1);

require_once __DIR__ . '/UserProfileCommandGateway.php';
require_once __DIR__ . '/../../libraries/domain/User.php';

final class UserProfileCommandService
{
	public function __construct(private UserProfileCommandGateway $gateway)
	{
	}

	public function isEmailUnique(string $email): bool
	{
		(new User())->set_email($email);
		return $this->gateway->isEmailUnique($email);
	}

	/** @param array<string, mixed> $data */
	public function update(string $email, array $data): bool
	{
		(new User())->set_email($email);
		$this->validateUpdateData($data);
		return $this->gateway->update($email, $data);
	}

	/** @param array<string, mixed> $data */
	private function validateUpdateData(array $data): void
	{
		if ($data === array()) {
			throw new InvalidArgumentException('User profile update is empty.');
		}

		$user = new User();
		foreach ($data as $field => $value) {
			match ($field) {
				'name' => $user->set_name($value),
				'email' => $user->set_email($value),
				'password' => $user->set_password($value),
				'institution' => $user->set_institution($value),
				'lattes_link' => $user->set_lattes_link($value),
				default => throw new InvalidArgumentException('User profile field is not supported.'),
			};
		}
	}
}
