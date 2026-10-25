<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

/**
 * Value of the `attribute` search parameter for `media=software`.
 */
enum ItunesSoftwareAttribute: string
{
    case SoftwareDeveloper = 'softwareDeveloper';
}
