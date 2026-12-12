<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class TermTest extends TestCase
{
    public function testItStoresTheDescriptionAndSynonyms(): void
    {
        $term = new Term();

        $term->set_description('systematic review');
        $term->set_synonyms('SLR');

        self::assertSame('systematic review', $term->get_description());
        self::assertSame(array('SLR'), $term->get_synonyms());
    }

    public function testItRejectsAnEmptyDescription(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Term())->set_description('');
    }

    public function testItRejectsNullSynonyms(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Term())->set_synonyms(null);
    }
}
