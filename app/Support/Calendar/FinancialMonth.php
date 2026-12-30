<?php

/*
 * FinancialMonth.php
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

namespace FireflyIII\Support\Calendar;

use Carbon\Carbon;

/**
 * A financial month starts on a chosen day, such as payday, and ends the day before that day in the next month.
 *
 * It is never just a "month": that word means a calendar month everywhere else in Firefly III (period "1M"). A financial
 * month has its own period, "FM" and the start day. "FM20" runs from the 20th to the 19th. The period holds everything
 * that is needed, so nothing here reads a preference or a session.
 *
 * It is a way to look at data, not data. Use it for views and plans. Never use it for real days, such as the day a bill
 * is due or the day a transaction took place.
 */
final readonly class FinancialMonth
{
    public const int FIRST_DAY  = 1;
    public const int LAST_DAY   = 28; // every month has a 28th.
    public const string PREFIX  = 'FM';

    private function __construct(
        public int $startDay
    ) {}

    /**
     * Null if this period is not a financial month: "1M", "1Y", or nonsense such as "FM0" and "FM31".
     */
    public static function fromPeriod(string $period): ?self
    {
        if (1 !== preg_match('/^FM([1-9]|1\d|2[0-8])$/D', $period, $matches)) {
            return null;
        }

        return new self((int) $matches[1]);
    }

    public static function onDay(int $startDay): self
    {
        return new self(max(self::FIRST_DAY, min(self::LAST_DAY, $startDay)));
    }

    public function period(): string
    {
        return self::PREFIX.$this->startDay;
    }

    /**
     * First moment of the financial month that contains this date.
     */
    public function start(Carbon $date): Carbon
    {
        $year  = (int) $date->format('Y');
        $month = (int) $date->format('n');
        if ((int) $date->format('j') < $this->startDay) {
            --$month; // setDate() turns month 0 into December of the year before.
        }

        return (clone $date)->setDate($year, $month, $this->startDay)->setTime(0, 0);
    }

    /**
     * Last second of the financial month that contains this date.
     */
    public function end(Carbon $date): Carbon
    {
        $start = $this->start($date);

        return $start->setDate((int) $start->format('Y'), (int) $start->format('n') + 1, $this->startDay - 1)->setTime(23, 59, 59);
    }
}
