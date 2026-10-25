<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Request;

use Scraper\Scraper\Attribute\Scraper;

/**
 * Parameters shared by every call to https://itunes.apple.com/search.
 */
#[Scraper(path: 'search')]
abstract class AbstractItunesSearchRequest extends ItunesRequest
{
    public function setTerm(string $term): static
    {
        $this->parameters['term'] = $term;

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
     * Number of results, between 1 and 200 (Apple default: 50).
     */
    public function setLimit(int $limit): static
    {
        if ($limit < 1 || $limit > 200) {
            throw new \InvalidArgumentException('Limit must be between : 1 to 200');
        }
        $this->parameters['limit'] = $limit;

        return $this;
    }

    /**
     * Language of the results, "en_us" (default) or "ja_jp".
     */
    public function setLang(string $lang): static
    {
        $this->parameters['lang'] = $lang;

        return $this;
    }

    /**
     * Search API version, 1 or 2.
     */
    public function setVersion(int $version): static
    {
        $this->parameters['version'] = $version;

        return $this;
    }

    /**
     * Whether explicit content must be included in the results.
     */
    public function setExplicit(bool $explicit): static
    {
        $this->parameters['explicit'] = $explicit ? 'Yes' : 'No';

        return $this;
    }

    protected function setParameter(string $name, \BackedEnum|string $value): static
    {
        $this->parameters[$name] = $value instanceof \BackedEnum ? (string) $value->value : $value;

        return $this;
    }
}
