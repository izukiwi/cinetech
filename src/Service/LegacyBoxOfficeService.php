<?php

declare(strict_types=1);

namespace App\Service;

final class LegacyBoxOfficeService
{
    public function formatBadge(array $entry): string
    {
        $tag = $entry['tag'] ?? null;

        if (null === $tag || '' === trim($tag)) {
            return $entry['title'];
        }

        return '[' . strtoupper($tag) . '] ' . $entry['title'];
    }

    /**
     * Moyenne des notes renseignées (les null sont ignorés). 0.0 s'il n'y en a aucune.
     *
     * @param array<int, int|float|null> $ratings
     */
    public function calculateAverageRating(array $ratings): float
    {
        $valid = array_filter($ratings, static fn ($rating) => null !== $rating);

        if ([] === $valid) {
            return 0.0;
        }

        return round(array_sum($valid) / count($valid), 1);
    }

    public function calculateTicketPrice(float $basePrice, int $age, bool $isMember): float
    {
        $price = $basePrice;

        if ($age < 18 || $age > 65) {
            $price *= 0.75;
        } elseif ($isMember) {
            $price *= 0.80;
        }

        return round($price, 2);
    }
}