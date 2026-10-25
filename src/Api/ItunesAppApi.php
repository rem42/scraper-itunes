<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Api;

use Scraper\Scraper\Exception\ScraperException;
use Scraper\ScraperItunes\Model\ItunesSearch;
use Scraper\ScraperItunes\Model\Software;

class ItunesAppApi extends AbstractItunesResultsApi
{
    public function execute(): object|array|bool|string
    {
        $search = parent::execute();
        $app = $search instanceof ItunesSearch ? ($search->results[0] ?? null) : null;

        if (!$app instanceof Software) {
            throw new ScraperException('iTunes application not found for this id');
        }

        return $app;
    }
}
