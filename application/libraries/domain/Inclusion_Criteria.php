<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

require_once __DIR__ . '/SelectionCriterion.php';

/**
 * Class to represent the Inclusion Criteria;
 */
class Inclusion_Criteria implements SelectionCriterion
{

	private int|string|null $id = null;
	private ?string $description = null;
	private ?bool $pre_selected = null;

	/**
	 * Inclusion Criteria constructor.
	 */
	public function __construct()
	{
	}

	/**
	 * Method to retrieve the criteria id.
	 * @return String id
	 */
	public function get_id(): int|string
	{
		if ($this->id === null) {
			throw new InvalidArgumentException('Id Criteria Invalid!');
		}

		return $this->id;
	}

	/**
	 * Method to change the criteria id.
	 * @param String $id
	 * @throws InvalidArgumentException
	 */
	public function set_id(mixed $id): self
	{
		if ((!is_int($id) && !is_string($id)) || (is_string($id) && trim($id) === '') || $id === 0) {
			throw  new  InvalidArgumentException("Id Criteria Invalid!");
		}
		$this->id = $id;

		return $this;
	}

	/**
	 * Method to retrieve the criteria description.
	 * @return String description
	 */
	public function get_description(): string
	{
		if ($this->description === null) {
			throw new InvalidArgumentException('Criteria Description Invalid!');
		}

		return $this->description;
	}

	/**
	 * Method to change the criteria description.
	 * @param String $description
	 * @throws InvalidArgumentException
	 */
	public function set_description(mixed $description): self
	{
		if (!is_string($description) || trim($description) === '') {
			throw  new  InvalidArgumentException("Criteria Description Invalid!");
		}
		$this->description = $description;

		return $this;
	}

	/**
	 * Method to retrieve the criteria preselected.
	 * @return boolean preselected
	 */
	public function get_pre_selected(): bool
	{
		if ($this->pre_selected === null) {
			throw new InvalidArgumentException('Criteria Preselected Invalid!');
		}

		return $this->pre_selected;
	}

	/**
	 * Method to change the criteria preselected.
	 * @param boolean $pre_selected
	 * @throws InvalidArgumentException
	 */
	public function set_pre_selected(mixed $pre_selected): self
	{
		if (!is_bool($pre_selected)) {
			throw  new  InvalidArgumentException("Criteria Preselected Invalid!");
		}
		$this->pre_selected = $pre_selected;

		return $this;
	}
}
