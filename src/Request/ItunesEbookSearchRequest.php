<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Request;

use Scraper\ScraperItunes\Enum\ItunesEbookAttribute;
use Scraper\ScraperItunes\Enum\ItunesEbookEntity;

class ItunesEbookSearchRequest extends AbstractItunesSearchRequest
{
    public function __construct()
    {
        $this->parameters['media'] = 'ebook';
    }

    public function setEntity(ItunesEbookEntity $entity): static
    {
        return $this->setParameter('entity', $entity);
    }

    public function setAttribute(ItunesEbookAttribute $attribute): static
    {
        return $this->setParameter('attribute', $attribute);
    }
}
