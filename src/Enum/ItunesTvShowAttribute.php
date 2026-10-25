<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

/**
 * Value of the `attribute` search parameter for `media=tvShow`.
 */
enum ItunesTvShowAttribute: string
{
    case GenreIndex = 'genreIndex';
    case TvEpisodeTerm = 'tvEpisodeTerm';
    case ShowTerm = 'showTerm';
    case TvSeasonTerm = 'tvSeasonTerm';
    case RatingIndex = 'ratingIndex';
    case DescriptionTerm = 'descriptionTerm';
}
