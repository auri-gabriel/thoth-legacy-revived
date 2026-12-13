<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

/*
* Class to represent the Research Question;
*/

class Research_Question
{

	private int|string|null $id = null;
	private ?string $description = null;

	/**
	 * Research Question constructor .
	 */
	public function __construct()
	{
	}

	/**
	 * Method to retrieve the question id.
	 * @return String id
	 */
	public function get_id(): int|string
	{
		if ($this->id === null) {
			throw new InvalidArgumentException('Question Id Invalid!');
		}

		return $this->id;
	}

	/**
	 * Method to change the question id.
	 * @param String $id
	 * @throws InvalidArgumentException
	 */
	public function set_id(mixed $id): self
	{
		if ((!is_int($id) && !is_string($id)) || (is_string($id) && trim($id) === '') || $id === 0) {
			throw  new  InvalidArgumentException("Question Id Invalid!");
		}
		$this->id = $id;

		return $this;
	}

	/**
	 * Method to retrieve the question description.
	 * @return String description
	 */
	public function get_description(): string
	{
		if ($this->description === null) {
			throw new InvalidArgumentException('Question Description Invalid!');
		}

		return $this->description;
	}

	/**
	 * Method to change the question description.
	 * @param String $description
	 * @throws InvalidArgumentException
	 */
	public function set_description(mixed $description): self
	{
		if (!is_string($description) || trim($description) === '') {
			throw  new  InvalidArgumentException("Question Description Invalid!");
		}
		$this->description = $description;

		return $this;
	}
}
