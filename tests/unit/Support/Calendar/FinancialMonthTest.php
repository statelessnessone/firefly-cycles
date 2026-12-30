<?php

/*
 * FinancialMonthTest.php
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

namespace Tests\unit\Support\Calendar;

use Carbon\Carbon;
use FireflyIII\Support\Calendar\FinancialMonth;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class FinancialMonthTest extends TestCase
{
    #[DataProvider('provideMonths')]
    public function testTheMonthHasTheRightFirstAndLastDay(int $day, string $date, string $start, string $end): void
    {
        $month = FinancialMonth::onDay($day);
        $given = new Carbon($date);
        $this->assertSame($start.' 00:00:00', $month->start($given)->format('Y-m-d H:i:s'));
        $this->assertSame($end.' 23:59:59', $month->end($given)->format('Y-m-d H:i:s'));
        $this->assertSame((new Carbon($date))->format('c'), $given->format('c'), 'The date that was passed in must not change.');
    }

    public static function provideMonths(): iterable
    {
        yield 'day before payday' => [20, '2026-12-19 23:59:59', '2026-11-20', '2026-12-19'];
        yield 'payday' => [20, '2026-12-20', '2026-12-20', '2027-01-19'];
        yield 'over new year, December side' => [20, '2026-12-30 15:04', '2026-12-20', '2027-01-19'];
        yield 'over new year, January side' => [20, '2027-01-05', '2026-12-20', '2027-01-19'];
        yield 'February' => [20, '2027-03-01', '2027-02-20', '2027-03-19'];
        yield 'leap day' => [28, '2028-02-29', '2028-02-28', '2028-03-27'];
        yield 'last allowed day in a short month' => [28, '2027-02-28', '2027-02-28', '2027-03-27'];
        yield 'from the 31st' => [20, '2027-01-31', '2027-01-20', '2027-02-19'];
        yield 'normal calendar month' => [1, '2028-02-10', '2028-02-01', '2028-02-29'];
    }

    public function testMonthsFollowEachOtherWithoutGapOrOverlap(): void
    {
        foreach (range(FinancialMonth::FIRST_DAY, FinancialMonth::LAST_DAY) as $day) {
            $month = FinancialMonth::onDay($day);
            $end   = $month->end(new Carbon('2026-01-31'));
            for ($i = 0; $i < 36; ++$i) {
                $next = (clone $end)->modify('+1 day');
                $this->assertSame($next->format('Y-m-d').' 00:00:00', $month->start($next)->format('Y-m-d H:i:s'));
                $end  = $month->end($next);
            }
            $this->assertSame('2029', $end->format('Y'), 'Exactly 36 months must have passed.');
        }
    }

    #[DataProvider('providePeriods')]
    public function testOnlyRealFinancialMonthsAreRecognised(string $period, ?int $expected): void
    {
        $month = FinancialMonth::fromPeriod($period);
        $this->assertSame($expected, $month?->startDay);
        if (null !== $month) {
            $this->assertSame($period, $month->period());
        }
    }

    public static function providePeriods(): iterable
    {
        yield ['FM1', 1];
        yield ['FM20', 20];
        yield ['FM28', 28];
        yield ['1M', null]; // a calendar month is not a financial month.
        yield ['monthly', null];
        yield ['MTD', null];
        yield ['FM', null];
        yield ['FM0', null];
        yield ['FM29', null];
        yield ['FM020', null];
        yield ['FM20 ', null];
        yield ["FM20\n", null];
        yield ['fm20', null];
        yield ['', null];
    }
}
