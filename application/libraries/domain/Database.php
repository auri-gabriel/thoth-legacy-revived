<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class to represent the Database;
 */
class Database
{

	private ?string $name = null;
	private ?string $link = null;

	/**
	 * Database constructor.
	 */
	public function __construct()
	{
	}


	/**
	 * Method to retrieve the database name.
	 * @return String name
	 */
	public function get_name(): string
	{
		if ($this->name === null) {
			throw new InvalidArgumentException('Database Name Invalid!');
		}

		return $this->name;
	}

	/**
	 * Method to change the database name.
	 * @param String $name
	 * @throws InvalidArgumentException
	 */
	public function set_name(mixed $name): self
	{
		if (!is_string($name) || trim($name) === '') {
			throw  new  InvalidArgumentException("Database Name Invalid!");
		}
		$this->name = $name;

		return $this;
	}

	/**
	 * Method to retrieve the database link.
	 * @return String link
	 */
	public function get_link(): string
	{
		if ($this->link === null) {
			throw new InvalidArgumentException('Database Link Invalid!');
		}

		return $this->link;
	}

	/**
	 * Method to change the database link.
	 * @param String $link
	 * @throws InvalidArgumentException
	 */
	public function set_link(mixed $link): self
	{
		if (!is_string($link) || trim($link) === '') {
			throw  new  InvalidArgumentException("Database Link Invalid!");
		}
		$this->link = $link;

		return $this;
	}

}
