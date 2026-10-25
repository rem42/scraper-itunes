<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Request;

use Scraper\Scraper\Attribute\Method;
use Scraper\Scraper\Attribute\Scheme;
use Scraper\Scraper\Attribute\Scraper;
use Scraper\Scraper\Request\RequestHeaders;
use Scraper\Scraper\Request\RequestQuery;
use Scraper\Scraper\Request\ScraperRequest;

#[Scraper(method: Method::GET, scheme: Scheme::HTTPS, host: 'itunes.apple.com')]
abstract class ItunesRequest extends ScraperRequest implements RequestQuery, RequestHeaders
{
    /** @var array<string, int|string> */
    protected array $parameters = [];

    /**
     * @return array<string, int|string>
     */
    public function getQuery(): array
    {
        return $this->parameters;
    }

    /**
     * @return array<string, string>
     */
    public function getHeaders(): array
    {
        return [
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/61.0.3163.100 Safari/537.36',
        ];
    }
}
