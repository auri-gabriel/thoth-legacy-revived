<?php

declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

/*
* Class to represent the User;
*/

class User
{

	private int|string|null $id = null;
	private ?string $name = null;
	private ?string $email = null;
	private ?string $password = null;
	private ?string $level = null;
	private ?string $institution = null;
	private ?string $lattes_link = null;

	/**
	 * Method to retrieve the user id.
	 * @return int id
	 */
	public function get_id(): int|string|null
	{
		return $this->id;
	}

	/**
	 * User constructor.
	 */
	public function __construct() {}

	/**
	 * Method to retrieve the term name.
	 * @return String name
	 */
	public function get_name(): ?string
	{
		return $this->name;
	}

	/**
	 * Method to change the user name
	 * @param String $name
	 * @throws InvalidArgumentException
	 */
	public function set_name(mixed $name): self
	{
		if (!is_string($name) || trim($name) === '') {
			throw  new  InvalidArgumentException("User Name Invalid!");
		}
		$this->name = $name;

		return $this;
	}

	/**
	 * Method to retrieve the user email.
	 * @return String email
	 */
	public function get_email(): ?string
	{
		return $this->email;
	}

	/**
	 * Method to change the user email.
	 * @param String $email
	 * @throws InvalidArgumentException
	 */
	public function set_email(mixed $email): self
	{
		if (!is_string($email) || trim($email) === '') {
			throw  new  InvalidArgumentException("User E-mail Invalid!");
		}
		$this->email = $email;

		return $this;
	}

	/**
	 * Method to retrieve the user password.
	 * @return String password
	 */
	public function get_password(): ?string
	{
		return $this->password;
	}

	/**
	 * Method to change the user email.
	 * @param String $password
	 * @throws InvalidArgumentException
	 */
	public function set_password(mixed $password): self
	{
		if (!is_string($password) || trim($password) === '') {
			throw  new  InvalidArgumentException("User Password Invalid!");
		}
		$this->password = $password;

		return $this;
	}

	/**
	 * Method to retrieve the user status.
	 * @return String level
	 */
	public function get_level(): ?string
	{
		return $this->level;
	}

	/**
	 * Method to change the user status.
	 * @param String $level
	 * @throws InvalidArgumentException
	 */
	public function set_level(mixed $level): self
	{
		if (!is_string($level) || trim($level) === '') {
			throw  new  InvalidArgumentException("User Status Invalid!");
		}
		$this->level = $level;

		return $this;
	}

	/**
	 * Method to retrieve the user institution.
	 * @return String institution
	 */
	public function get_institution(): ?string
	{
		return $this->institution;
	}

	/**
	 * Method to change the user institution.
	 * @param String $institution
	 * @throws InvalidArgumentException
	 */
	public function set_institution(mixed $institution): self
	{
		if (!is_string($institution) || trim($institution) === '') {
			throw  new  InvalidArgumentException("User Institution Invalid!");
		}
		$this->institution = $institution;

		return $this;
	}

	/**
	 * Method to retrieve the user lattes link.
	 * @return String lattes_link
	 */
	public function get_lattes_link(): ?string
	{
		return $this->lattes_link;
	}

	/**
	 * Method to change the user lattes link.
	 * @param String $lattes_link
	 * @throws InvalidArgumentException
	 */
	public function set_lattes_link(mixed $lattes_link): self
	{
		if (!is_string($lattes_link) || trim($lattes_link) === '') {
			throw  new  InvalidArgumentException("User Lattes Link Invalid!");
		}
		$this->lattes_link = $lattes_link;

		return $this;
	}

	public function set_id(mixed $id): self
	{
		if ((!is_int($id) && !is_string($id)) || (is_string($id) && trim($id) === '') || $id === 0) {
			throw new InvalidArgumentException('User Id Invalid!');
		}

		$this->id = $id;

		return $this;
	}
}
