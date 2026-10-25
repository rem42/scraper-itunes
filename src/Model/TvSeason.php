<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Model;

class TvSeason extends ItunesResult
{
    public ?string $collectionType = null;
    public ?string $copyright = null;
    public ?int $trackCount = null;
    public ?string $longDescription = null;
    public ?string $shortDescription = null;
    public ?float $collectionHdPrice = null;
    public ?int $primaryGenreId = null;
}
