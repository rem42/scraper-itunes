<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

/**
 * Value of the `entity` search parameter for `media=tvShow`.
 */
enum ItunesTvShowEntity: string
{
    case TvEpisode = 'tvEpisode';
    case TvSeason = 'tvSeason';
}
