<?php

declare(strict_types=1);

namespace Scraper\ScraperItunes\Tests\Request;

use Scraper\ScraperItunes\Enum\ItunesEbookAttribute;
use Scraper\ScraperItunes\Enum\ItunesMovieAttribute;
use Scraper\ScraperItunes\Enum\ItunesMovieEntity;
use Scraper\ScraperItunes\Enum\ItunesMusicEntity;
use Scraper\ScraperItunes\Enum\ItunesReviewSort;
use Scraper\ScraperItunes\Enum\ItunesSoftwareEntity;
use Scraper\ScraperItunes\Enum\ItunesTvShowEntity;
use Scraper\ScraperItunes\Model\Album;
use Scraper\ScraperItunes\Model\CustomerReview;
use Scraper\ScraperItunes\Model\Ebook;
use Scraper\ScraperItunes\Model\ItunesSearch;
use Scraper\ScraperItunes\Model\Movie;
use Scraper\ScraperItunes\Model\MusicArtist;
use Scraper\ScraperItunes\Model\Software;
use Scraper\ScraperItunes\Model\Song;
use Scraper\ScraperItunes\Model\TvEpisode;
use Scraper\ScraperItunes\Model\TvSeason;
use Scraper\ScraperItunes\Request\ItunesAppRequest;
use Scraper\ScraperItunes\Request\ItunesCustomerReviewsRequest;
use Scraper\ScraperItunes\Request\ItunesEbookSearchRequest;
use Scraper\ScraperItunes\Request\ItunesLookupRequest;
use Scraper\ScraperItunes\Request\ItunesMovieSearchRequest;
use Scraper\ScraperItunes\Request\ItunesMusicSearchRequest;
use Scraper\ScraperItunes\Request\ItunesSearchRequest;
use Scraper\ScraperItunes\Request\ItunesSoftwareSearchRequest;
use Scraper\ScraperItunes\Request\ItunesTvShowSearchRequest;

/**
 * @internal
 */
class ItunesRequestTest extends AbstractRequestTestCase
{
    public function testMovieSearch(): void
    {
        $request = (new ItunesMovieSearchRequest())
            ->setTerm('inception')
            ->setCountry('FR')
            ->setEntity(ItunesMovieEntity::Movie)
            ->setAttribute(ItunesMovieAttribute::MovieTerm)
        ;

        $this->assertSame(
            ['media' => 'movie', 'term' => 'inception', 'country' => 'FR', 'entity' => 'movie', 'attribute' => 'movieTerm'],
            $request->getQuery()
        );

        $result = $this->getClient('search_movie.json')->send($request);

        $this->assertInstanceOf(ItunesSearch::class, $result);
        $this->assertSame(1, $result->resultCount);
        $movie = $result->results[0];
        $this->assertInstanceOf(Movie::class, $movie);
        $this->assertSame('Inception', $movie->trackName);
        $this->assertSame(8880000, $movie->trackTimeMillis);
        $this->assertSame(3.0, $movie->trackRentalPrice);
        $this->assertTrue($movie->hasITunesExtras);
        $this->assertSame('2010-07-16', $movie->releaseDate?->format('Y-m-d'));
    }

    public function testMusicSearchMapsEachResultType(): void
    {
        $request = (new ItunesMusicSearchRequest())->setTerm('daft punk')->setEntity(ItunesMusicEntity::Song);
        $this->assertSame('music', $request->getQuery()['media']);

        $result = $this->getClient('search_music.json')->send($request);

        $this->assertInstanceOf(ItunesSearch::class, $result);
        $this->assertInstanceOf(MusicArtist::class, $result->results[0]);
        $this->assertSame(468749, $result->results[0]->amgArtistId);
        $this->assertInstanceOf(Album::class, $result->results[1]);
        $this->assertSame(13, $result->results[1]->trackCount);
        $this->assertInstanceOf(Song::class, $result->results[2]);
        $this->assertSame('Get Lucky', $result->results[2]->trackName);
        $this->assertSame(8, $result->results[2]->trackNumber);
        $this->assertSame(1.29, $result->results[2]->trackPrice);
    }

    public function testTvShowSearch(): void
    {
        $request = (new ItunesTvShowSearchRequest())->setTerm('breaking bad')->setEntity(ItunesTvShowEntity::TvSeason);
        $this->assertSame('tvShow', $request->getQuery()['media']);
        $this->assertSame('tvSeason', $request->getQuery()['entity']);

        $result = $this->getClient('search_tvshow.json')->send($request);

        $this->assertInstanceOf(ItunesSearch::class, $result);
        $this->assertInstanceOf(TvSeason::class, $result->results[0]);
        $this->assertSame(19.99, $result->results[0]->collectionHdPrice);
        $this->assertInstanceOf(TvEpisode::class, $result->results[1]);
        $this->assertSame('Pilot', $result->results[1]->trackName);
    }

    public function testSoftwareSearch(): void
    {
        $request = (new ItunesSoftwareSearchRequest())->setTerm('instagram')->setEntity(ItunesSoftwareEntity::IPadSoftware);
        $this->assertSame('software', $request->getQuery()['media']);
        $this->assertSame('iPadSoftware', $request->getQuery()['entity']);

        $result = $this->getClient('search_software.json')->send($request);

        $this->assertInstanceOf(ItunesSearch::class, $result);
        $app = $result->results[0];
        $this->assertInstanceOf(Software::class, $app);
        $this->assertSame(389801252, $app->trackId);
        $this->assertSame('com.burbn.instagram', $app->bundleId);
        $this->assertSame(['FR', 'EN'], $app->languageCodesISO2A);
        $this->assertSame(0.0, $app->price);
        $this->assertSame('312345678', $app->fileSizeBytes);
        $this->assertFalse($app->isGameCenterEnabled);
        $this->assertSame(28000000, $app->userRatingCount);
        $this->assertSame(['6008', '6005'], $app->genreIds);
    }

    public function testEbookSearch(): void
    {
        $request = (new ItunesEbookSearchRequest())->setTerm('rowling')->setAttribute(ItunesEbookAttribute::AuthorTerm);
        $this->assertSame('ebook', $request->getQuery()['media']);
        $this->assertSame('authorTerm', $request->getQuery()['attribute']);

        $result = $this->getClient('search_ebook.json')->send($request);

        $this->assertInstanceOf(ItunesSearch::class, $result);
        $book = $result->results[0];
        $this->assertInstanceOf(Ebook::class, $book);
        $this->assertSame([1234], $book->artistIds);
        $this->assertSame(2345678, $book->fileSizeBytes);
        $this->assertSame(9.99, $book->price);
    }

    public function testGenericSearchAndLimits(): void
    {
        $request = (new ItunesSearchRequest())
            ->setTerm('a')
            ->setMedia('all')
            ->setLimit(10)
            ->setLang('ja_jp')
            ->setVersion(2)
            ->setExplicit(false)
        ;

        $this->assertSame(
            ['term' => 'a', 'media' => 'all', 'limit' => 10, 'lang' => 'ja_jp', 'version' => 2, 'explicit' => 'No'],
            $request->getQuery()
        );

        $this->expectException(\InvalidArgumentException::class);
        $request->setLimit(201);
    }

    public function testLookupReturnsAllResults(): void
    {
        $request = (new ItunesLookupRequest())->setId(389801252)->setCountry('FR');

        $this->assertSame(['id' => '389801252', 'country' => 'FR'], $request->getQuery());
        $this->assertInstanceOf(ItunesSearch::class, $this->getClient('search_software.json')->send($request));
    }

    public function testAppRequestReturnsSoftware(): void
    {
        $app = $this->getClient('search_software.json')->send((new ItunesAppRequest())->setId(389801252));

        $this->assertInstanceOf(Software::class, $app);
        $this->assertSame('Instagram', $app->trackName);
    }

    public function testCustomerReviews(): void
    {
        $request = (new ItunesCustomerReviewsRequest())->setId(389801252)->setLang('FR')->setSortBy(ItunesReviewSort::MostHelpful);

        $this->assertSame('fr', $request->getLang());

        $result = $this->getClient('reviews.json')->send($request);

        $this->assertInstanceOf(CustomerReview::class, $result);
        $this->assertCount(2, $result->reviews);
        $this->assertSame('Super', $result->reviews[0]->title);
        $this->assertSame(5, $result->reviews[0]->rating);
        $this->assertSame('Alice', $result->reviews[0]->author);
        $this->assertSame(3, $result->reviews[0]->voteCount);
        $this->assertSame('Bob', $result->reviews[1]->author);
        $this->assertNull($result->reviews[1]->authorUri);
    }
}
