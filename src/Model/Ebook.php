<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Model;

class Ebook extends ItunesResult
{
    /** @var array<int, int> */
    public ?array $artistIds = null;
    /** @var array<int, string> */
    public ?array $genres = null;
    /** @var array<int, string> */
    public ?array $genreIds = null;
    public ?string $description = null;
    public ?string $formattedPrice = null;
    public ?float $price = null;
    public ?int $fileSizeBytes = null;
    public ?float $averageUserRating = null;
    public ?int $userRatingCount = null;
    public ?string $sellerName = null;
}
