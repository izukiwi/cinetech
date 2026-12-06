<?php

namespace App\Tests\Service;

use App\Entity\Movie;
use App\Entity\WatchlistItem;
use App\Service\WatchlistStats;
use PHPUnit\Framework\TestCase;

final class WatchlistStatsTest extends TestCase
{
    private function makeItem(int $duration, bool $watched): WatchlistItem
    {
        $movie = new Movie();
        $movie->setDuration($duration);

        $item = new WatchlistItem();
        $item->setMovie($movie);
        if ($watched) {
            $item->markAsWatched();
        }

        return $item;
    }

    public function testTotalDurationIsTheSumOfMovieDurations(): void
    {
        $stats = new WatchlistStats();
        $items = [$this->makeItem(100, false), $this->makeItem(120, true)];

        $this->assertSame(220, $stats->totalDuration($items));
    }

    public function testCompletionRateIsThePercentageOfWatchedMovies(): void
    {
        $stats = new WatchlistStats();
        $items = [
            $this->makeItem(90, true),
            $this->makeItem(90, false),
            $this->makeItem(90, false),
            $this->makeItem(90, false),
        ];

        $this->assertSame(25.0, $stats->completionRate($items));
    }

    public function testCompletionRateOfAnEmptyListIsZero(): void
    {
        $this->assertSame(0.0, (new WatchlistStats())->completionRate([]));
    }

    public function testMarkingAsWatchedSetsTheDateAndBackToWatchClearsIt(): void
    {
        $item = $this->makeItem(90, false);
        $this->assertNull($item->getWatchedAt());

        $item->markAsWatched();
        $this->assertTrue($item->isWatched());
        $this->assertNotNull($item->getWatchedAt());

        $item->markAsToWatch();
        $this->assertFalse($item->isWatched());
        $this->assertNull($item->getWatchedAt());
    }
}