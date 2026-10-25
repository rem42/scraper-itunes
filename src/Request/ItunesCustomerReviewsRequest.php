<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Request;

use Scraper\Scraper\Attribute\Scraper;
use Scraper\ScraperItunes\Enum\ItunesReviewSort;

#[Scraper(path: '/{lang}/rss/customerreviews/page={page}/id={id}/sortby={sortBy}/json')]
class ItunesCustomerReviewsRequest extends ItunesRequest
{
    private string $lang = 'us';
    private int $page = 1;
    private int $id;
    private ItunesReviewSort $sortBy = ItunesReviewSort::MostRecent;

    public function getLang(): string
    {
        return $this->lang;
    }

    /**
     * Two-letter ISO country code of the store, lowercase (e.g. "fr").
     */
    public function setLang(string $lang): static
    {
        $this->lang = strtolower($lang);

        return $this;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    /**
     * Page number, between 1 and 10.
     */
    public function setPage(int $page): static
    {
        $this->page = $page;

        return $this;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getSortBy(): ItunesReviewSort
    {
        return $this->sortBy;
    }

    public function setSortBy(ItunesReviewSort $sortBy): static
    {
        $this->sortBy = $sortBy;

        return $this;
    }
}
