<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Api;

use Scraper\ScraperItunes\Model\CustomerReview;
use Scraper\ScraperItunes\Model\Review;

/**
 * Parses the "customerreviews" RSS JSON feed, where every value is wrapped as {"label": "..."}.
 */
class ItunesCustomerReviewsApi extends AbstractItunesApi
{
    public function execute(): object|array|bool|string
    {
        $content = $this->decode();
        $feed = \is_array($content['feed'] ?? null) ? $content['feed'] : [];
        $entries = \is_array($feed['entry'] ?? null) ? $feed['entry'] : [];

        // A feed with a single review is not wrapped in a list
        if (isset($entries['id'])) {
            $entries = [$entries];
        }

        $customerReview = new CustomerReview();
        foreach ($entries as $entry) {
            // The feed may start with an entry describing the application: it has no rating
            if (\is_array($entry) && isset($entry['im:rating'])) {
                $customerReview->reviews[] = $this->buildReview($entry);
            }
        }

        return $customerReview;
    }

    /**
     * @param array<mixed> $entry
     */
    private function buildReview(array $entry): Review
    {
        $review = new Review();
        $review->id = $this->label($entry, 'id');
        $review->title = $this->label($entry, 'title');
        $review->content = $this->label($entry, 'content');
        $review->version = $this->label($entry, 'im:version');
        $rating = $this->label($entry, 'im:rating');
        $review->rating = null === $rating ? null : (int) $rating;
        $voteSum = $this->label($entry, 'im:voteSum');
        $review->voteSum = null === $voteSum ? null : (int) $voteSum;
        $voteCount = $this->label($entry, 'im:voteCount');
        $review->voteCount = null === $voteCount ? null : (int) $voteCount;

        $author = \is_array($entry['author'] ?? null) ? $entry['author'] : [];
        $review->author = $this->label($author, 'name');
        $review->authorUri = $this->label($author, 'uri');

        $updated = $this->label($entry, 'updated');
        $review->updated = null === $updated ? null : new \DateTimeImmutable($updated);

        return $review;
    }

    /**
     * @param array<mixed> $data
     */
    private function label(array $data, string $key): ?string
    {
        $value = $data[$key] ?? null;
        $label = \is_array($value) ? ($value['label'] ?? null) : null;

        return \is_scalar($label) ? (string) $label : null;
    }
}
