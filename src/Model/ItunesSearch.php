<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Model;

/**
 * Response of the search and lookup endpoints.
 */
class ItunesSearch
{
    public int $resultCount = 0;

    /** @var array<int, ItunesResult> */
    public array $results = [];
}
