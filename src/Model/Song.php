<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Model;

class Song extends ItunesResult
{
    public ?int $trackTimeMillis = null;
    public ?int $discCount = null;
    public ?int $discNumber = null;
    public ?int $trackCount = null;
    public ?int $trackNumber = null;
    public ?int $collectionArtistId = null;
    public ?string $collectionArtistName = null;
    public ?string $collectionArtistViewUrl = null;
    public ?bool $isStreamable = null;
}
