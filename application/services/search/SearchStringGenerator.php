<?php

declare(strict_types=1);

final class SearchStringGenerator
{
	/**
	 * @param array<int, object> $terms
	 */
	public function generate(array $terms, string $database): string
	{
		$string = $this->databasePrefix($database);
		$count = 0;

		foreach ($terms as $term) {
			if ($count > 0) {
				$string .= ' AND ';
			}
			if ($database === 'ENGINEERING VILLAGE') {
				$string .= '(';
			}

			$string .= '(' . $this->quoteIfNeeded($term->get_description());
			foreach ($term->get_synonyms() as $synonym) {
				$string .= $database === 'ACM' ? ' ' : ' OR ';
				$string .= $this->quoteIfNeeded($synonym);
			}
			$string .= ')';
			if ($database === 'ENGINEERING VILLAGE') {
				$string .= ' WN KY)';
			}
			$count++;
		}

		if ($database === 'ENGINEERING VILLAGE') {
			$string .= ' AND ({english} WN LA)';
		}

		return $string;
	}

	private function databasePrefix(string $database): string
	{
		return match ($database) {
			'SCOPUS' => 'TITLE-ABS-KEY ',
			'ENGINEERING VILLAGE' => '(',
			default => '',
		};
	}

	private function quoteIfNeeded(string $value): string
	{
		return preg_match('/\s/', $value) ? '"' . $value . '"' : $value;
	}
}
