<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Model;

class TvEpisode extends ItunesResult
{
    public ?int $trackTimeMillis = null;
    public ?int $discCount = null;
    public ?int $discNumber = null;
    public ?int $trackCount = null;
    public ?int $trackNumber = null;
    public ?string $longDescription = null;
    public ?string $shortDescription = null;
    public ?float $collectionHdPrice = null;
    public ?float $trackHdPrice = null;
    public ?float $trackRentalPrice = null;
    public ?float $trackHdRentalPrice = null;
}
