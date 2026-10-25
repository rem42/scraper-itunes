<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Request;

use Scraper\ScraperItunes\Enum\ItunesSoftwareAttribute;
use Scraper\ScraperItunes\Enum\ItunesSoftwareEntity;

class ItunesSoftwareSearchRequest extends AbstractItunesSearchRequest
{
    public function __construct()
    {
        $this->parameters['media'] = 'software';
    }

    public function setEntity(ItunesSoftwareEntity $entity): static
    {
        return $this->setParameter('entity', $entity);
    }

    public function setAttribute(ItunesSoftwareAttribute $attribute): static
    {
        return $this->setParameter('attribute', $attribute);
    }
}
