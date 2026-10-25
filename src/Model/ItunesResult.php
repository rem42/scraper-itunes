<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Model;

/**
 * Fields shared by every result of the search and lookup endpoints. Unknown result types fall back to this class.
 */
class ItunesResult
{
    public ?string $wrapperType = null;
    public ?string $kind = null;
    public ?int $artistId = null;
    public ?string $artistName = null;
    public ?string $artistViewUrl = null;
    public ?int $collectionId = null;
    public ?string $collectionName = null;
    public ?string $collectionCensoredName = null;
    public ?string $collectionViewUrl = null;
    public ?int $trackId = null;
    public ?string $trackName = null;
    public ?string $trackCensoredName = null;
    public ?string $trackViewUrl = null;
    public ?string $previewUrl = null;
    public ?string $artworkUrl30 = null;
    public ?string $artworkUrl60 = null;
    public ?string $artworkUrl100 = null;
    public ?float $collectionPrice = null;
    public ?float $trackPrice = null;
    public ?\DateTimeImmutable $releaseDate = null;
    public ?string $collectionExplicitness = null;
    public ?string $trackExplicitness = null;
    public ?string $country = null;
    public ?string $currency = null;
    public ?string $primaryGenreName = null;
    public ?string $contentAdvisoryRating = null;
}
