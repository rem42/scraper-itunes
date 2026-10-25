<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Request;

use Scraper\ScraperItunes\Enum\ItunesMedia;

/**
 * Generic search: any media / entity / attribute combination (see the typed requests for a safer API).
 */
class ItunesSearchRequest extends AbstractItunesSearchRequest
{
    public function setMedia(ItunesMedia|string $media): static
    {
        return $this->setParameter('media', $media);
    }

    public function setEntity(\BackedEnum|string $entity): static
    {
        return $this->setParameter('entity', $entity);
    }

    public function setAttribute(\BackedEnum|string $attribute): static
    {
        return $this->setParameter('attribute', $attribute);
    }
}
