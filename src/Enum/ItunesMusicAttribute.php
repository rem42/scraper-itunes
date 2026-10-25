<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

/**
 * Value of the `attribute` search parameter for `media=music`.
 */
enum ItunesMusicAttribute: string
{
    case MixTerm = 'mixTerm';
    case GenreIndex = 'genreIndex';
    case ArtistTerm = 'artistTerm';
    case ComposerTerm = 'composerTerm';
    case AlbumTerm = 'albumTerm';
    case RatingIndex = 'ratingIndex';
    case SongTerm = 'songTerm';
}
