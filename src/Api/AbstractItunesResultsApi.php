<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Api;

use Scraper\ScraperItunes\Model\Album;
use Scraper\ScraperItunes\Model\Ebook;
use Scraper\ScraperItunes\Model\ItunesResult;
use Scraper\ScraperItunes\Model\ItunesSearch;
use Scraper\ScraperItunes\Model\Movie;
use Scraper\ScraperItunes\Model\MusicArtist;
use Scraper\ScraperItunes\Model\MusicVideo;
use Scraper\ScraperItunes\Model\Software;
use Scraper\ScraperItunes\Model\Song;
use Scraper\ScraperItunes\Model\TvEpisode;
use Scraper\ScraperItunes\Model\TvSeason;

/**
 * Search and lookup return a heterogeneous "results" list: each item is mapped to its model
 * from its "kind" / "wrapperType" / "collectionType".
 */
abstract class AbstractItunesResultsApi extends AbstractItunesApi
{
    public function execute(): object|array|bool|string
    {
        $content = $this->decode();
        /** @var array<int, array<string, mixed>> $items */
        $items = \is_array($content['results'] ?? null) ? $content['results'] : [];

        $search = new ItunesSearch();
        $search->resultCount = \is_int($content['resultCount'] ?? null) ? $content['resultCount'] : \count($items);
        $search->results = array_map($this->denormalizeResult(...), array_values($items));

        return $search;
    }

    /**
     * @param array<string, mixed> $item
     */
    protected function denormalizeResult(array $item): ItunesResult
    {
        $class = $this->resolveClass($item);
        $dates = [];

        // Apple serves whole prices as JSON integers (e.g. "price": 0) while the models expose them as float.
        // Dates are hydrated by hand: the serializer does not build \DateTimeImmutable from the ISO 8601 strings.
        foreach ((new \ReflectionClass($class))->getProperties(\ReflectionProperty::IS_PUBLIC) as $property) {
            $name = $property->getName();
            $type = $property->getType();
            if (!$type instanceof \ReflectionNamedType || !isset($item[$name])) {
                continue;
            }
            if ('float' === $type->getName() && \is_int($item[$name])) {
                $item[$name] = (float) $item[$name];
            }
            if (\DateTimeImmutable::class === $type->getName()) {
                if (\is_string($item[$name])) {
                    $dates[$name] = $item[$name];
                }
                unset($item[$name]);
            }
        }

        /** @var ItunesResult $result */
        $result = $this->serializer->denormalize($item, $class);
        foreach ($dates as $name => $date) {
            $result->{$name} = new \DateTimeImmutable($date);
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $item
     *
     * @return class-string<ItunesResult>
     */
    protected function resolveClass(array $item): string
    {
        $kind = $item['kind'] ?? null;
        if (\is_string($kind)) {
            $byKind = match ($kind) {
                'feature-movie' => Movie::class,
                'song' => Song::class,
                'music-video' => MusicVideo::class,
                'tv-episode' => TvEpisode::class,
                'software', 'mac-software' => Software::class,
                'ebook' => Ebook::class,
                default => null,
            };
            if (null !== $byKind) {
                return $byKind;
            }
        }

        return match ($item['wrapperType'] ?? null) {
            'software' => Software::class,
            'artist' => MusicArtist::class,
            'collection' => 'TV Season' === ($item['collectionType'] ?? null) ? TvSeason::class : Album::class,
            default => ItunesResult::class,
        };
    }
}
