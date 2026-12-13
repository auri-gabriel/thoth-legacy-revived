<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

/*
* Class to represent the Term;
*/

class Term
{

	private ?string $description = null;
	/** @var array<int, string> */
	private array $synonyms = array();

	/**
	 * Term constructor.
	 */
	public function __construct()
	{
	}

	/**
	 * Method to retrieve the term description.
	 * @return String description
	 */
	public function get_description(): string
	{
		if ($this->description === null) {
			throw new InvalidArgumentException('Term Description Invalid!');
		}

		return $this->description;
	}

	/**
	 * Method to change the term description.
	 * @param String $description
	 * @throws InvalidArgumentException
	 */
	public function set_description(mixed $description): self
	{
		if (!is_string($description) || trim($description) === '') {
			throw  new  InvalidArgumentException("Term Description Invalid!");
		}
		$this->description = $description;

		return $this;
	}

	/**
	 * Method to retrieve the term synonyms.
	 * @return array(String) synonyms
	 */
	/** @return array<int, string> */
	public function get_synonyms(): array
	{
		return $this->synonyms;
	}

	/**
	 * Method to change the term synonyms.
	 * @param string $synonym
	 * @throws InvalidArgumentException
	 */
	public function set_synonyms(mixed $synonym): self
	{
		if (!is_string($synonym) || trim($synonym) === '') {
			throw  new  InvalidArgumentException("Term Synonyms Invalid!");
		}
		$this->synonyms[] = $synonym;

		return $this;
	}

}
