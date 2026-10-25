<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Model;

class Album extends ItunesResult
{
    public ?string $collectionType = null;
    public ?int $amgArtistId = null;
    public ?string $copyright = null;
    public ?int $trackCount = null;
    public ?int $collectionArtistId = null;
    public ?string $collectionArtistName = null;
}
