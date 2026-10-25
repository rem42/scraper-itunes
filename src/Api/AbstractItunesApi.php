<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Api;

use Scraper\Scraper\Api\AbstractApi;
use Scraper\Scraper\Exception\ScraperException;

abstract class AbstractItunesApi extends AbstractApi
{
    /**
     * @return array<mixed>
     *
     * @throws ScraperException
     */
    protected function decode(): array
    {
        $content = json_decode($this->response->getContent(), true, 512, \JSON_THROW_ON_ERROR);

        if (!\is_array($content)) {
            throw new ScraperException('iTunes response is not a JSON object');
        }

        return $content;
    }
}
