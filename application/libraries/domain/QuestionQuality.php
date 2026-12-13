<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

/*
* Class to represent the Question Quality;
*/

class QuestionQuality
{

	private int|float|null $weight = null;
	private ?ScoreQuality $min_to_approve = null;
	/** @var array<int, ScoreQuality> */
	private array $scores = array();
	private int|string|null $id = null;
	private ?string $description = null;

	/**
	 * QuestionQuality constructor.
	 */
	public function __construct()
	{
	}

	/**
	 * Method to retrieve the question quality weight.
	 * @return float weight
	 */
	public function get_weight(): int|float
	{
		if ($this->weight === null) {
			throw new InvalidArgumentException('Question Quality Weight Invalid!');
		}

		return $this->weight;
	}

	/**
	 * Method to change the question quality weight.
	 * @param float $weight
	 * @throws InvalidArgumentException
	 */
	public function set_weight(mixed $weight): self
	{
		if (is_bool($weight) || !is_int($weight) && !is_float($weight) && !is_string($weight) || (is_string($weight) && trim($weight) === '') || !is_numeric($weight) || !is_finite((float) $weight) || (float) $weight <= 0.0) {
			throw  new  InvalidArgumentException("Question Quality Weight Invalid!");
		}
		$this->weight = is_int($weight) ? $weight : (float) $weight;

		return $this;
	}

	/**
	 * Method to retrieve the question quality min to approve.
	 * @return ScoreQuality|null min_to_approve
	 */
	public function get_min_to_approve(): ?ScoreQuality
	{
		return $this->min_to_approve;
	}

	/**
	 * Method to change the question quality min to approve.
	 * @param ScoreQuality|null $min_to_approve
	 * @throws InvalidArgumentException
	 */
	public function set_min_to_approve(mixed $min_to_approve): self
	{
		if ($min_to_approve !== null && !$min_to_approve instanceof ScoreQuality) {
			throw new InvalidArgumentException('Question Quality Minimum Score Invalid!');
		}
		$this->min_to_approve = $min_to_approve;

		return $this;
	}

	/**
	 * Method to retrieve the question quality scores.
	 * @return ScoreQuality[] scores
	 */
	/** @return array<int, ScoreQuality> */
	public function get_scores(): array
	{
		return $this->scores;
	}

	/**
	 * Method to change the question quality scores.
	 * @param ScoreQuality $score
	 * @throws InvalidArgumentException
	 */
	public function set_scores(mixed $score): self
	{
		if (!$score instanceof ScoreQuality) {
			throw  new  InvalidArgumentException("Question Quality Scores Invalid!");
		}
		$this->scores[] = $score;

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
