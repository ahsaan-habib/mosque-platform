<?php

namespace Tests\Unit;

use App\Support\PrayerPosterBuilder;
use PHPUnit\Framework\TestCase;

class PrayerPosterBuilderTest extends TestCase
{
    public function test_normalized_columns_keep_order_and_flags(): void
    {
        $columns = PrayerPosterBuilder::normalizedColumns([
            ['key' => 'day_label', 'label' => 'Miladi Date', 'enabled' => true, 'order' => 3, 'accent' => false],
            ['key' => 'fajr', 'label' => 'Fajr', 'enabled' => true, 'order' => 1, 'accent' => true],
            ['key' => 'maghrib', 'label' => 'Maghrib', 'enabled' => false, 'order' => 2, 'accent' => true],
        ]);

        $this->assertSame('fajr', $columns[0]['key']);
        $this->assertTrue($columns[0]['accent']);
        $this->assertSame('maghrib', $columns[1]['key']);
        $this->assertFalse($columns[1]['enabled']);
        $this->assertSame('day_label', $columns[2]['key']);
        $this->assertSame('Miladi Date', $columns[2]['label']);
    }
}
