<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

/**
 * Value of the `media` search parameter.
 */
enum ItunesMedia: string
{
    case Movie = 'movie';
    case Podcast = 'podcast';
    case Music = 'music';
    case MusicVideo = 'musicVideo';
    case Audiobook = 'audiobook';
    case ShortFilm = 'shortFilm';
    case TvShow = 'tvShow';
    case Software = 'software';
    case Ebook = 'ebook';
    case All = 'all';
}
