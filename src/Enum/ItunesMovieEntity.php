<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

/**
 * Value of the `entity` search parameter for `media=movie`.
 */
enum ItunesMovieEntity: string
{
    case MovieArtist = 'movieArtist';
    case Movie = 'movie';
}
