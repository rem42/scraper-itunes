<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Model;

class MusicArtist extends ItunesResult
{
    public ?string $artistType = null;
    public ?string $artistLinkUrl = null;
    public ?int $amgArtistId = null;
    public ?int $primaryGenreId = null;
}
