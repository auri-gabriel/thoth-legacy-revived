<?php

declare(strict_types=1);

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Class to represent the Paper;
 */
class Paper
{

	private int|string|null $id = null;
	private ?string $title = null;
	private ?string $author = null;
	private ?string $abstract = null;
	private int|string|null $year = null;
	private ?string $keywords = null;
	private ?string $type = null;
	private ?string $publisher = null;
	private ?string $journal = null;
	private ?string $pages = null;
	private int|string|null $num_pages = null;
	private ?string $volume = null;
	private ?string $doi = null;
	private ?string $url = null;
	private ?string $issn = null;
	private ?string $address = null;
	private ?string $location = null;
	private ?string $isbn = null;
	private ?string $note = null;
	private ?string $book_title = null;
	private ?string $bib_key = null;
	private ?string $added_at = null;
	private ?string $updated_at = null;
	private ?string $database = null;
	private int|string|null $status_selection = null;
	private int|string|null $status_extraction = null;
	private int|float|string|null $score = null;
	private int|string|null $status_quality = null;
	private ?string $rule_quality = null;

	/**
	 * Paper constructor.
	 */
	public function __construct()
	{
	}

	/**
	 * @return mixed
	 */
	public function get_rule_quality(): ?string
	{
		return $this->rule_quality;
	}

	/**
	 * @param mixed $rule_quality
	 * @return Paper
	 */
	public function set_rule_quality(mixed $rule_quality): self
	{
		$this->rule_quality = $this->optionalText($rule_quality, 'Quality Rule');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_id(): int|string|null
	{
		return $this->id;
	}

	/**
	 * @param mixed $id
	 * @return Paper
	 */
	public function set_id(mixed $id): self
	{
		if ((!is_int($id) && !is_string($id)) || (is_string($id) && trim($id) === '') || $id === 0) {
			throw new InvalidArgumentException('Paper Id Invalid!');
		}
		$this->id = $id;
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_title(): ?string
	{
		return $this->title;
	}

	/**
	 * @param mixed $title
	 * @return Paper
	 */
	public function set_title(mixed $title): self
	{
		if (!is_string($title) || trim($title) === '') {
			throw new InvalidArgumentException('Paper Title Invalid!');
		}
		$this->title = $title;
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_author(): ?string
	{
		return $this->author;
	}

	/**
	 * @param mixed $author
	 * @return Paper
	 */
	public function set_author(mixed $author): self
	{
		if (!is_string($author) || trim($author) === '') {
			throw new InvalidArgumentException('Paper Author Invalid!');
		}
		$this->author = $author;
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_abstract(): ?string
	{
		return $this->abstract;
	}

	/**
	 * @param mixed $abstract
	 * @return Paper
	 */
	public function set_abstract(mixed $abstract): self
	{
		$this->abstract = $this->optionalText($abstract, 'Abstract');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_year(): int|string|null
	{
		return $this->year;
	}

	/**
	 * @param mixed $year
	 * @return Paper
	 */
	public function set_year(mixed $year): self
	{
		if ((!is_int($year) && !is_string($year)) || (is_string($year) && trim($year) === '') || $year === 0) {
			throw new InvalidArgumentException('Paper Year Invalid!');
		}
		$this->year = $year;
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_keywords(): ?string
	{
		return $this->keywords;
	}

	/**
	 * @param mixed $keywords
	 * @return Paper
	 */
	public function set_keywords(mixed $keywords): self
	{
		$this->keywords = $this->optionalText($keywords, 'Keywords');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_type(): ?string
	{
		return $this->type;
	}

	/**
	 * @param mixed $type
	 * @return Paper
	 */
	public function set_type(mixed $type): self
	{
		$this->type = $this->optionalText($type, 'Type');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_publisher(): ?string
	{
		return $this->publisher;
	}

	/**
	 * @param mixed $publisher
	 * @return Paper
	 */
	public function set_publisher(mixed $publisher): self
	{
		$this->publisher = $this->optionalText($publisher, 'Publisher');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_journal(): ?string
	{
		return $this->journal;
	}

	/**
	 * @param mixed $journal
	 * @return Paper
	 */
	public function set_journal(mixed $journal): self
	{
		$this->journal = $this->optionalText($journal, 'Journal');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_pages(): ?string
	{
		return $this->pages;
	}

	/**
	 * @param mixed $pages
	 * @return Paper
	 */
	public function set_pages(mixed $pages): self
	{
		$this->pages = $this->optionalText($pages, 'Pages');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_num_pages(): int|string|null
	{
		return $this->num_pages;
	}

	/**
	 * @param mixed $num_pages
	 * @return Paper
	 */
	public function set_num_pages(mixed $num_pages): self
	{
		if ($num_pages !== null && !is_int($num_pages) && !is_string($num_pages)) {
			throw new InvalidArgumentException('Paper Number Of Pages Invalid!');
		}
		$this->num_pages = $num_pages;
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_volume(): ?string
	{
		return $this->volume;
	}

	/**
	 * @param mixed $volume
	 * @return Paper
	 */
	public function set_volume(mixed $volume): self
	{
		$this->volume = $this->optionalText($volume, 'Volume');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_doi(): ?string
	{
		return $this->doi;
	}

	/**
	 * @param mixed $doi
	 * @return Paper
	 */
	public function set_doi(mixed $doi): self
	{
		$this->doi = $this->optionalText($doi, 'DOI');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_url(): ?string
	{
		return $this->url;
	}

	/**
	 * @param mixed $url
	 * @return Paper
	 */
	public function set_url(mixed $url): self
	{
		$this->url = $this->optionalText($url, 'URL');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_issn(): ?string
	{
		return $this->issn;
	}

	/**
	 * @param mixed $issn
	 * @return Paper
	 */
	public function set_issn(mixed $issn): self
	{
		$this->issn = $this->optionalText($issn, 'ISSN');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_address(): ?string
	{
		return $this->address;
	}

	/**
	 * @param mixed $address
	 * @return Paper
	 */
	public function set_address(mixed $address): self
	{
		$this->address = $this->optionalText($address, 'Address');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_location(): ?string
	{
		return $this->location;
	}

	/**
	 * @param mixed $location
	 * @return Paper
	 */
	public function set_location(mixed $location): self
	{
		$this->location = $this->optionalText($location, 'Location');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_isbn(): ?string
	{
		return $this->isbn;
	}

	/**
	 * @param mixed $isbn
	 * @return Paper
	 */
	public function set_isbn(mixed $isbn): self
	{
		$this->isbn = $this->optionalText($isbn, 'ISBN');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_note(): ?string
	{
		return $this->note;
	}

	/**
	 * @param mixed $note
	 * @return Paper
	 */
	public function set_note(mixed $note): self
	{
		$this->note = $this->optionalText($note, 'Note');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_book_title(): ?string
	{
		return $this->book_title;
	}

	/**
	 * @param mixed $book_title
	 * @return Paper
	 */
	public function set_book_title(mixed $book_title): self
	{
		$this->book_title = $this->optionalText($book_title, 'Book Title');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_bib_key(): ?string
	{
		return $this->bib_key;
	}

	/**
	 * @param mixed $bib_key
	 * @return Paper
	 */
	public function set_bib_key(mixed $bib_key): self
	{
		$this->bib_key = $this->optionalText($bib_key, 'BibTeX Key');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_added_at(): ?string
	{
		return $this->added_at;
	}

	/**
	 * @param mixed $added_at
	 * @return Paper
	 */
	public function set_added_at(mixed $added_at): self
	{
		$this->added_at = $this->optionalText($added_at, 'Added At');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_updated_at(): ?string
	{
		return $this->updated_at;
	}

	/**
	 * @param mixed $updated_at
	 * @return Paper
	 */
	public function set_updated_at(mixed $updated_at): self
	{
		$this->updated_at = $this->optionalText($updated_at, 'Updated At');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_database(): ?string
	{
		return $this->database;
	}

	/**
	 * @param mixed $database
	 * @return Paper
	 */
	public function set_database(mixed $database): self
	{
		$this->database = $this->optionalText($database, 'Database');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_status_selection(): int|string|null
	{
		return $this->status_selection;
	}

	/**
	 * @param mixed $status_selection
	 * @return Paper
	 */
	public function set_status_selection(mixed $status_selection): self
	{
		$this->status_selection = $this->optionalScalar($status_selection, 'Selection Status');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_status_extraction(): int|string|null
	{
		return $this->status_extraction;
	}

	/**
	 * @param mixed $status_extraction
	 * @return Paper
	 */
	public function set_status_extraction(mixed $status_extraction): self
	{
		$this->status_extraction = $this->optionalScalar($status_extraction, 'Extraction Status');
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_score(): int|float|string|null
	{
		return $this->score;
	}

	/**
	 * @param mixed $score
	 * @return Paper
	 */
	public function set_score(mixed $score): self
	{
		if (
			$score !== null
			&& (
				is_bool($score)
				|| !is_int($score) && !is_float($score) && !is_string($score)
				|| is_string($score) && trim($score) === ''
				|| !is_numeric($score)
				|| !is_finite((float) $score)
			)
		) {
			throw new InvalidArgumentException('Paper Score Invalid!');
		}
		$this->score = $score;
		return $this;
	}

	/**
	 * @return mixed
	 */
	public function get_status_quality(): int|string|null
	{
		return $this->status_quality;
	}

	/**
	 * @param mixed $status_quality
	 * @return Paper
	 */
	public function set_status_quality(mixed $status_quality): self
	{
		$this->status_quality = $this->optionalScalar($status_quality, 'Quality Status');
		return $this;
	}

	private function optionalText(mixed $value, string $field): ?string
	{
		if ($value !== null && !is_string($value)) {
			throw new InvalidArgumentException('Paper ' . $field . ' Invalid!');
		}

		return $value;
	}

	private function optionalScalar(mixed $value, string $field): int|string|null
	{
		if ($value !== null && !is_int($value) && !is_string($value)) {
			throw new InvalidArgumentException('Paper ' . $field . ' Invalid!');
		}

		return $value;
	}

}

