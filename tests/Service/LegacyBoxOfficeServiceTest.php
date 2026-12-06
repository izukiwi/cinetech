<?php

namespace App\Tests\Service;

use App\Service\LegacyBoxOfficeService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class LegacyBoxOfficeServiceTest extends TestCase
{
    private LegacyBoxOfficeService $service;

    protected function setUp(): void
    {
        $this->service = new LegacyBoxOfficeService();
    }

    public function testBadgeWithTagIsUppercasedAndPrefixed(): void
    {
        $this->assertSame('[IMAX] Inception', $this->service->formatBadge(['title' => 'Inception', 'tag' => 'imax']));
    }

    public function testBadgeWithoutTagReturnsTheTitleOnly(): void
    {
        $this->assertSame("Anatomie d'une chute", $this->service->formatBadge(['title' => "Anatomie d'une chute", 'tag' => null]));
    }

    public function testAverageRatingIsRoundedToOneDecimal(): void
    {
        $this->assertEqualsWithDelta(4.7, $this->service->calculateAverageRating([5, 4, 5]), 0.001);
    }

    public function testAverageRatingIgnoresMissingRatings(): void
    {
        $this->assertEqualsWithDelta(4.5, $this->service->calculateAverageRating([5, null, 4]), 0.001);
    }

    public function testAverageRatingOfNoRatingsIsZero(): void
    {
        $this->assertSame(0.0, $this->service->calculateAverageRating([]));
    }

    #[DataProvider('priceProvider')]
    public function testTicketPrice(float $base, int $age, bool $member, float $expected): void
    {
        $this->assertEqualsWithDelta($expected, $this->service->calculateTicketPrice($base, $age, $member), 0.001);
    }

    public static function priceProvider(): array
    {
        return [
            'adulte plein tarif' => [12.0, 30, false, 12.0],
            'adulte membre -20%' => [12.0, 30, true, 9.6],
            'mineur -25%' => [12.0, 17, false, 9.0],
            'mineur membre : -25% seulement' => [12.0, 17, true, 9.0],
            '18 ans : plein tarif' => [12.0, 18, false, 12.0],
            '65 ans : plein tarif (règle actuelle)' => [12.0, 65, false, 12.0],
            'plus de 65 ans -25%' => [12.0, 66, false, 9.0],
            'senior membre : -25% seulement' => [12.0, 66, true, 9.0],
        ];
    }
}