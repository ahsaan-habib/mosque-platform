<?php

namespace Tests\Unit;

use App\Support\HijriCalendar;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class HijriCalendarTest extends TestCase
{
    public function test_it_returns_hijri_parts_and_label(): void
    {
        $hijri = HijriCalendar::fromGregorian(CarbonImmutable::parse('2026-03-28'));

        $this->assertGreaterThanOrEqual(1, $hijri['year']);
        $this->assertGreaterThanOrEqual(1, $hijri['month']);
        $this->assertLessThanOrEqual(12, $hijri['month']);
        $this->assertGreaterThanOrEqual(1, $hijri['day']);
        $this->assertLessThanOrEqual(30, $hijri['day']);
        $this->assertNotEmpty($hijri['month_name']);
        $this->assertStringContainsString('AH', $hijri['label']);
    }

    public function test_it_can_shift_hijri_dates_forward_and_backward(): void
    {
        $base = HijriCalendar::fromGregorian(CarbonImmutable::parse('2026-03-28'));

        $next = HijriCalendar::shiftDays($base['year'], $base['month'], $base['day'], 1);
        $previous = HijriCalendar::shiftDays($base['year'], $base['month'], $base['day'], -1);

        $this->assertSame(
            HijriCalendar::fromGregorian(CarbonImmutable::parse('2026-03-29'))['label'],
            $next['label'],
        );
        $this->assertSame(
            HijriCalendar::fromGregorian(CarbonImmutable::parse('2026-03-27'))['label'],
            $previous['label'],
        );
    }

    public function test_it_can_shift_from_gregorian_baseline_consistently_across_month_boundaries(): void
    {
        $dates = [
            '2026-03-30',
            '2026-03-31',
            '2026-04-01',
            '2026-04-02',
        ];

        foreach ($dates as $date) {
            $baseline = HijriCalendar::fromGregorian(CarbonImmutable::parse($date));
            $shifted = HijriCalendar::shiftDays($baseline['year'], $baseline['month'], $baseline['day'], 1);
            $expected = HijriCalendar::fromGregorian(CarbonImmutable::parse($date)->addDay());

            $this->assertSame($expected['year'], $shifted['year']);
            $this->assertSame($expected['month'], $shifted['month']);
            $this->assertSame($expected['day'], $shifted['day']);
            $this->assertSame($expected['month_name'], $shifted['month_name']);
        }
    }
}
