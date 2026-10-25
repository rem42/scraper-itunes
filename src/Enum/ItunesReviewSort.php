<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

enum ItunesReviewSort: string
{
    case MostRecent = 'mostRecent';
    case MostHelpful = 'mostHelpful';
}
