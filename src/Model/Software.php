<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Model;

/**
 * Application of the App Store (iPhone, iPad and Mac).
 */
class Software extends ItunesResult
{
    /** @var array<int, string> */
    public ?array $ipadScreenshotUrls = null;
    /** @var array<int, string> */
    public ?array $appletvScreenshotUrls = null;
    /** @var array<int, string> */
    public ?array $screenshotUrls = null;
    /** @var array<int, string> */
    public ?array $features = null;
    /** @var array<int, string> */
    public ?array $supportedDevices = null;
    /** @var array<int, string> */
    public ?array $advisories = null;
    /** @var array<int, string> */
    public ?array $languageCodesISO2A = null;
    /** @var array<int, string> */
    public ?array $genres = null;
    /** @var array<int, string> */
    public ?array $genreIds = null;
    public ?bool $isGameCenterEnabled = null;
    public ?bool $isVppDeviceBasedLicensingEnabled = null;
    public ?string $artworkUrl512 = null;
    public ?string $fileSizeBytes = null;
    public ?string $sellerUrl = null;
    public ?string $sellerName = null;
    public ?string $trackContentRating = null;
    public ?string $version = null;
    public ?string $bundleId = null;
    public ?string $description = null;
    public ?string $releaseNotes = null;
    public ?string $minimumOsVersion = null;
    public ?string $formattedPrice = null;
    public ?float $price = null;
    public ?int $primaryGenreId = null;
    public ?\DateTimeImmutable $currentVersionReleaseDate = null;
    public ?float $averageUserRating = null;
    public ?float $averageUserRatingForCurrentVersion = null;
    public ?int $userRatingCount = null;
    public ?int $userRatingCountForCurrentVersion = null;
}
