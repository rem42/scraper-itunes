<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Request;

use Scraper\Scraper\Attribute\Scraper;

/**
 * https://itunes.apple.com/lookup: fetch one or more items by identifier.
 * At least one identifier must be provided (id, amgArtistId, amgAlbumId, amgVideoId, upc, isbn, bundleId).
 */
#[Scraper(path: 'lookup')]
class ItunesLookupRequest extends ItunesRequest
{
    public function setId(int|string $id): static
    {
        $this->parameters['id'] = (string) $id;

        return $this;
    }

    public function setAmgArtistId(int|string $id): static
    {
        $this->parameters['amgArtistId'] = (string) $id;

        return $this;
    }

    public function setAmgAlbumId(int|string $id): static
    {
        $this->parameters['amgAlbumId'] = (string) $id;

        return $this;
    }

    public function setAmgVideoId(int|string $id): static
    {
        $this->parameters['amgVideoId'] = (string) $id;

        return $this;
    }

    public function setUpc(string $upc): static
    {
        $this->parameters['upc'] = $upc;

        return $this;
    }

    public function setIsbn(string $isbn): static
    {
        $this->parameters['isbn'] = $isbn;

        return $this;
    }

    public function setBundleId(string $bundleId): static
    {
        $this->parameters['bundleId'] = $bundleId;

        return $this;
    }

    /**
     * Two-letter ISO country code of the store, e.g. "FR".
     */
    public function setCountry(string $country): static
    {
        $this->parameters['country'] = $country;

        return $this;
    }

    /**
     * Related entity to return along with the item, e.g. "song" or "album" for an artist lookup.
     */
    public function setEntity(\BackedEnum|string $entity): static
    {
        $this->parameters['entity'] = $entity instanceof \BackedEnum ? (string) $entity->value : $entity;

        return $this;
    }

    public function setLimit(int $limit): static
    {
        if ($limit < 1 || $limit > 200) {
            throw new \InvalidArgumentException('Limit must be between : 1 to 200');
        }
        $this->parameters['limit'] = $limit;

        return $this;
    }

    /**
     * Sort of the related entities, "recent" is the only value supported by Apple.
     */
    public function setSort(string $sort): static
    {
        $this->parameters['sort'] = $sort;

        return $this;
    }
}
