<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

/**
 * Value of the `attribute` search parameter for `media=ebook`.
 */
enum ItunesEbookAttribute: string
{
    case EbookTerm = 'ebookTerm';
    case AuthorTerm = 'authorTerm';
    case GenreIndex = 'genreIndex';
}
