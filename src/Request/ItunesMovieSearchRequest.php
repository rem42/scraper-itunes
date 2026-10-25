<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Request;

use Scraper\ScraperItunes\Enum\ItunesMovieAttribute;
use Scraper\ScraperItunes\Enum\ItunesMovieEntity;

class ItunesMovieSearchRequest extends AbstractItunesSearchRequest
{
    public function __construct()
    {
        $this->parameters['media'] = 'movie';
    }

    public function setEntity(ItunesMovieEntity $entity): static
    {
        return $this->setParameter('entity', $entity);
    }

    public function setAttribute(ItunesMovieAttribute $attribute): static
    {
        return $this->setParameter('attribute', $attribute);
    }
}
