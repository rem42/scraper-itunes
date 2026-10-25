<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Enum;

/**
 * Value of the `entity` search parameter for `media=software`.
 */
enum ItunesSoftwareEntity: string
{
    case Software = 'software';
    case IPadSoftware = 'iPadSoftware';
    case MacSoftware = 'macSoftware';
}
