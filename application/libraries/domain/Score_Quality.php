<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

/*
* Class to represent the Score Quality;
*/

class Score_Quality
{
	private ?string $score_rule = null;
	private int|float|null $score = null;
	private ?string $description = null;

	/**
	 * Score_Quality constructor.
	 */
	public function __construct()
	{
	}

	/**
	 * Method to retrieve the score quality score rule.
	 * @return string score_rule
	 */
	public function get_score_rule(): string
	{
		if ($this->score_rule === null) {
			throw new InvalidArgumentException('Score Quality Score Rule Invalid!');
		}

		return $this->score_rule;
	}

	/**
	 * Method to change the score quality score rule.
	 * @param string $score_rule
	 * @throws InvalidArgumentException
	 */
	public function set_score_rule(mixed $score_rule): self
	{
		if (!is_string($score_rule) || trim($score_rule) === '') {
			throw  new  InvalidArgumentException("Score Quality Score Rule Invalid!");
		}
		$this->score_rule = $score_rule;

		return $this;
	}

	/**
	 * Method to retrieve the score quality score.
	 * @return int description
	 */
	public function get_score(): int|float
	{
		if ($this->score === null) {
			throw new InvalidArgumentException('Score Quality Score Invalid!');
		}

		return $this->score;
	}

	/**
	 * Method to change the score quality score.
	 * @param int $score
	 * @throws InvalidArgumentException
	 */
	public function set_score(mixed $score): self
	{
		if (!is_numeric($score) || is_bool($score) || !is_finite((float) $score)) {
			throw  new  InvalidArgumentException("Score Quality Score Invalid!");
		}
		$this->score = is_int($score) ? $score : (float) $score;

		return $this;
	}

	/**
	 * Method to retrieve the score quality description.
	 * @return string description
	 */
	public function get_description(): string
	{
		if ($this->description === null) {
			throw new InvalidArgumentException('Score Quality Description Invalid!');
		}

		return $this->description;
	}

	/**
	 * Method to change the score quality description.
	 * @param string $description
	 * @throws InvalidArgumentException
	 */
	public function set_description(mixed $description): self
	{
		if (!is_string($description) || trim($description) === '') {
			throw  new  InvalidArgumentException("Score Quality Description Invalid!");
		}
		$this->description = $description;

		return $this;
	}

}
