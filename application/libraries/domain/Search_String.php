<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

/*
* Class to represent the Search String;
*/

class Search_String
{

	private ?string $description = null;
	private ?Database $database = null;

	/**
	 * Search_String constructor.
	 */
	public function __construct()
	{
	}

	/**
	 * Method to retrieve the search string description.
	 * @return String description
	 */
	public function get_description(): string
	{
		if ($this->description === null) {
			throw new InvalidArgumentException('Search String Description Invalid!');
		}

		return $this->description;
	}

	/**
	 * Method to change the search string description.
	 * @param String $description
	 * @throws InvalidArgumentException
	 */
	public function set_description(mixed $description): self
	{
		if (!is_string($description) || trim($description) === '') {
			throw  new  InvalidArgumentException("Search String Description Invalid!");
		}
		$this->description = $description;

		return $this;
	}

	/**
	 * Method to retrieve the search string database.
	 * @return Database database
	 */
	public function get_database(): Database
	{
		if ($this->database === null) {
			throw new InvalidArgumentException('Search String Database Invalid!');
		}

		return $this->database;
	}

	/**
	 * Method to change the search string database.
	 * @param String $database
	 * @throws InvalidArgumentException
	 */
	public function set_database(mixed $database): self
	{
		if (!$database instanceof Database) {
			throw  new  InvalidArgumentException("Search String Database Invalid!");
		}
		$this->database = $database;

		return $this;
	}

}
