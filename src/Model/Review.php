<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Model;

class Review
{
    public ?string $id = null;
    public ?string $title = null;
    public ?string $content = null;
    public ?int $rating = null;
    public ?string $version = null;
    public ?int $voteSum = null;
    public ?int $voteCount = null;
    public ?string $author = null;
    public ?string $authorUri = null;
    public ?\DateTimeImmutable $updated = null;
}
