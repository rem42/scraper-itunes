<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

/**
 * Value of the `attribute` search parameter for `media=movie`.
 */
enum ItunesMovieAttribute: string
{
    case ActorTerm = 'actorTerm';
    case GenreIndex = 'genreIndex';
    case ArtistTerm = 'artistTerm';
    case ShortFilmTerm = 'shortFilmTerm';
    case ProducerTerm = 'producerTerm';
    case RatingTerm = 'ratingTerm';
    case DirectorTerm = 'directorTerm';
    case ReleaseYearTerm = 'releaseYearTerm';
    case FeatureFilmTerm = 'featureFilmTerm';
    case MovieArtistTerm = 'movieArtistTerm';
    case MovieTerm = 'movieTerm';
    case RatingIndex = 'ratingIndex';
    case DescriptionTerm = 'descriptionTerm';
}
