<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

/*
* Class to represent the Quality Score;
*/

class Quality_Score
{

	private int|float|null $start_interval = null;
	private int|float|null $end_interval = null;
	private ?string $description = null;

	/**
	 * Quality_Score constructor.
	 */
	public function __construct()
	{
	}

	/**
	 * Method to retrieve the quality score start interval.
	 * @return float start_interval
	 */
	public function get_start_interval(): int|float
	{
		if ($this->start_interval === null) {
			throw new InvalidArgumentException('Quality Score Start Interval Invalid!');
		}

		return $this->start_interval;
	}

	/**
	 * Method to change the quality score start interval.
	 * @param float $start_interval
	 * @throws InvalidArgumentException
	 */
	public function set_start_interval(mixed $start_interval): self
	{
		if (!is_numeric($start_interval) || is_bool($start_interval) || !is_finite((float) $start_interval)) {
			throw  new  InvalidArgumentException("Quality Score Start Interval Invalid!");
		}
		$normalized = is_int($start_interval) ? $start_interval : (float) $start_interval;
		if ($this->end_interval !== null && $normalized > $this->end_interval) {
			throw new InvalidArgumentException('Quality Score Interval Bounds Invalid!');
		}
		$this->start_interval = $normalized;

		return $this;
	}

	/**
	 * Method to retrieve the quality score end interval.
	 * @return float end_interval
	 */
	public function get_end_interval(): int|float
	{
		if ($this->end_interval === null) {
			throw new InvalidArgumentException('Quality Score End Interval Invalid!');
		}

		return $this->end_interval;
	}

	/**
	 * Method to change the quality score end interval.
	 * @param float $end_interval
	 * @throws InvalidArgumentException
	 */
	public function set_end_interval(mixed $end_interval): self
	{
		if (!is_numeric($end_interval) || is_bool($end_interval) || !is_finite((float) $end_interval)) {
			throw  new  InvalidArgumentException("Quality Score End Interval Invalid!");
		}
		$normalized = is_int($end_interval) ? $end_interval : (float) $end_interval;
		if ($this->start_interval !== null && $normalized < $this->start_interval) {
			throw new InvalidArgumentException('Quality Score Interval Bounds Invalid!');
		}
		$this->end_interval = $normalized;

		return $this;
	}

	/**
	 * Method to retrieve the quality score description.
	 * @return String description
	 */
	public function get_description(): string
	{
		if ($this->description === null) {
			throw new InvalidArgumentException('Quality Score Description Invalid!');
		}

		return $this->description;
	}

	/**
	 * Method to change the quality score description.
	 * @param String $description
	 * @throws InvalidArgumentException
	 */
	public function set_description(mixed $description): self
	{
		if (!is_string($description) || trim($description) === '') {
			throw  new  InvalidArgumentException("Quality Score Description Invalid!");
		}
		$this->description = $description;

		return $this;
	}

}
