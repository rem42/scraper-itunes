<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Request;

use Scraper\ScraperItunes\Enum\ItunesMusicAttribute;
use Scraper\ScraperItunes\Enum\ItunesMusicEntity;

class ItunesMusicSearchRequest extends AbstractItunesSearchRequest
{
    public function __construct()
    {
        $this->parameters['media'] = 'music';
    }

    public function setEntity(ItunesMusicEntity $entity): static
    {
        return $this->setParameter('entity', $entity);
    }

    public function setAttribute(ItunesMusicAttribute $attribute): static
    {
        return $this->setParameter('attribute', $attribute);
    }
}
