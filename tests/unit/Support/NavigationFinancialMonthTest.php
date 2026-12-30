<?php

/*
 * NavigationFinancialMonthTest.php
 * This file is part of a fork of Firefly III (https://github.com/firefly-iii).
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

declare(strict_types=1);

namespace Tests\unit\Support;

use Carbon\Carbon;
use FireflyIII\Support\Navigation;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\integration\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class NavigationFinancialMonthTest extends TestCase
{
    private Navigation $navigation;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();
        $this->navigation = new Navigation();
    }

    public function testAllMethodsAgreeOnTheSameMonth(): void
    {
        $date  = new Carbon('2026-12-30 15:16');
        $start = '2026-12-20 00:00:00';
        $end   = '2027-01-19 23:59:59';
        $this->assertSame($start, $this->navigation->startOfPeriod($date, 'FM20')->format('Y-m-d H:i:s'));
        $this->assertSame($start, $this->navigation->updateStartDate('FM20', $date->copy())->format('Y-m-d H:i:s'));
        $this->assertSame($end, $this->navigation->endOfPeriod($date, 'FM20')->format('Y-m-d H:i:s'));
        $this->assertSame($end, $this->navigation->updateEndDate('FM20', new Carbon($start))->format('Y-m-d H:i:s'));
        $this->assertSame($end, $this->navigation->endOfX($date, 'FM20', null)->format('Y-m-d H:i:s'));
        $this->assertSame('2027-01-20', $this->navigation->addPeriod(new Carbon($start), 'FM20')->toDateString());
        $this->assertSame('2026-11-20', $this->navigation->subtractPeriod(new Carbon($start), 'FM20')->toDateString());
        $this->assertStringContainsString('20', $this->navigation->periodShow($date, 'FM20'));
        $this->assertStringContainsString('19', $this->navigation->periodShow($date, 'FM20'));
    }

    /**
     * Changing the lens may not change the total: whatever the period, every day is counted exactly once.
     */
    #[DataProvider('provideLenses')]
    public function testEveryDayIsCountedOnce(string $lens): void
    {
        $total = 0;
        $days  = [];
        for ($day = new Carbon('2025-01-01'); $day->year < 2029; $day->addDay()) {
            $amount     = $day->dayOfYear * 7 % 1000;
            $total += $amount;
            $key        = $this->navigation->startOfPeriod($day, $lens)->toDateString();
            $days[$key] = ($days[$key] ?? 0) + $amount;
            $this->assertTrue($day->betweenIncluded($this->navigation->startOfPeriod($day, $lens), $this->navigation->endOfPeriod($this->navigation->startOfPeriod($day, $lens), $lens)));
        }
        $this->assertSame($total, array_sum($days));
    }

    public static function provideLenses(): iterable
    {
        yield 'calendar month' => ['1M'];
        yield 'from the 1st' => ['FM1'];
        yield 'from the 20th' => ['FM20'];
        yield 'from the 28th' => ['FM28'];
    }

    public function testFromTheFirstIsTheSameAsACalendarMonth(): void
    {
        for ($day = new Carbon('2027-01-01'); $day->year < 2029; $day->addDays(3)) {
            $start = $this->navigation->startOfPeriod($day, '1M');
            $this->assertSame($start->toDateString(), $this->navigation->startOfPeriod($day, 'FM1')->toDateString());
            $this->assertSame($this->navigation->endOfPeriod($start, '1M')->toDateString(), $this->navigation->endOfPeriod($start, 'FM1')->toDateString());
        }
    }
}
