<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Model;

class Movie extends ItunesResult
{
    public ?int $trackTimeMillis = null;
    public ?string $longDescription = null;
    public ?string $shortDescription = null;
    public ?float $trackRentalPrice = null;
    public ?float $trackHdPrice = null;
    public ?float $trackHdRentalPrice = null;
    public ?float $collectionHdPrice = null;
    public ?bool $hasITunesExtras = null;
}
