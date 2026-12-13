<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

require_once __DIR__ . '/QuestionExtractionType.php';

/*
* Class to represent the Question Extraction;
*/

class Question_Extraction
{

	private int|string|null $id = null;
	private ?string $description = null;
	/** @var array<int, string> */
	private array $options = array();
	private ?string $type = null;

	/**
	 * Question_Extraction constructor .
	 */
	public function __construct()
	{
	}

	/**
	 * Method to retrieve the question extraction options.
	 * @return array(String) options
	 */
	/** @return array<int, string> */
	public function get_options(): array
	{
		return $this->options;
	}

	/**
	 * Method to change the question extraction options.
	 * @param string $option
	 * @throws InvalidArgumentException
	 */
	public function set_options(mixed $option): self
	{
		if (!is_string($option) || trim($option) === '') {
			throw  new  InvalidArgumentException("Question Extraction Options Invalid!");
		}
		$this->options[] = $option;

		return $this;
	}

	/**
	 * Method to retrieve the question extraction type.
	 * @return String type
	 */
	public function get_type(): string
	{
		if ($this->type === null) {
			throw new InvalidArgumentException('Question Extraction Type Invalid!');
		}

		return $this->type;
	}

	/**
	 * Method to change the question extraction type.
	 * @param String $type
	 * @throws InvalidArgumentException
	 */
	public function set_type(mixed $type): self
	{
		if (!is_string($type) || QuestionExtractionType::tryFrom($type) === null) {
			throw  new  InvalidArgumentException("Question Extraction Type Invalid!");
		}
		$this->type = QuestionExtractionType::from($type)->value;

		return $this;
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
