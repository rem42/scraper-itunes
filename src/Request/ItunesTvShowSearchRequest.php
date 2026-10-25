<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Request;

use Scraper\ScraperItunes\Enum\ItunesTvShowAttribute;
use Scraper\ScraperItunes\Enum\ItunesTvShowEntity;

class ItunesTvShowSearchRequest extends AbstractItunesSearchRequest
{
    public function __construct()
    {
        $this->parameters['media'] = 'tvShow';
    }

    public function setEntity(ItunesTvShowEntity $entity): static
    {
        return $this->setParameter('entity', $entity);
    }

    public function setAttribute(ItunesTvShowAttribute $attribute): static
    {
        return $this->setParameter('attribute', $attribute);
    }
}
