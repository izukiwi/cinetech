<?php

namespace App\Service;

use App\Entity\WatchlistItem;

final class WatchlistStats
{
    /** @param iterable<WatchlistItem> $items */
    public function totalDuration(iterable $items): int
    {
        $total = 0;
        foreach ($items as $item) {
            $total += $item->getMovie()?->getDuration() ?? 0;
        }

        return $total;
    }

    /** Pourcentage (0 à 100) de films déjà vus. */
    public function completionRate(iterable $items): float
    {
        $count = 0;
        $watched = 0;
        foreach ($items as $item) {
            ++$count;
            if ($item->isWatched()) {
                ++$watched;
            }
        }

        return 0 === $count ? 0.0 : round($watched / $count * 100, 1);
    }
}