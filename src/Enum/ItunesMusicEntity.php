<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

/**
 * Value of the `entity` search parameter for `media=music`.
 */
enum ItunesMusicEntity: string
{
    case MusicArtist = 'musicArtist';
    case MusicTrack = 'musicTrack';
    case Album = 'album';
    case MusicVideo = 'musicVideo';
    case Mix = 'mix';
    case Song = 'song';
}
