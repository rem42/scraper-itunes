<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

/**
 * Value of the `entity` search parameter for `media=ebook`.
 */
enum ItunesEbookEntity: string
{
    case Ebook = 'ebook';
}
