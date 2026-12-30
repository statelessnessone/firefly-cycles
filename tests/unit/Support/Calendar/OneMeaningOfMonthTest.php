<?php

/*
 * OneMeaningOfMonthTest.php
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

use FilesystemIterator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Views must ask Navigation where a period starts and ends, so they work for calendar months ("1M") and for financial
 * months ("FM20"). Code that works out a month by itself skips that. This list holds every place that still does, and
 * why that is fine. If this test fails: use Navigation, or add the place here with a reason.
 *
 * @internal
 *
 * @coversNothing
 */
final class OneMeaningOfMonthTest extends TestCase
{
    private const array CALENDAR_MONTHS = [
        'app/Console/Commands/Tools/ApplyRules.php' => 1, // command line default.
        'app/Helpers/Functions/helpers.php' => 1, // only used without a session.
        'app/Helpers/Report/ReportHelper.php' => 3, // calendar month reports.
        'app/Http/Controllers/Account/ShowController.php' => 1, // only used without a session.
        'app/Http/Controllers/Category/ShowController.php' => 2, // only used without a session.
        'app/Http/Controllers/Chart/AccountController.php' => 9, // only used without a session.
        'app/Http/Controllers/Chart/BillController.php' => 2, // only used without a session.
        'app/Http/Controllers/Chart/BudgetController.php' => 2, // only used without a session.
        'app/Http/Controllers/Chart/CategoryController.php' => 2, // only used without a session.
        'app/Http/Controllers/HomeController.php' => 4, // only used without a session.
        'app/Http/Controllers/JavascriptController.php' => 2, // only used without a session.
        'app/Http/Controllers/Json/BoxController.php' => 3, // only used without a session.
        'app/Http/Controllers/PiggyBank/ShowController.php' => 1, // only used without a session.
        'app/Http/Controllers/Report/CategoryController.php' => 2, // calendar month reports.
        'app/Support/Binder/Date.php' => 6, // links to calendar month reports.
        'app/Support/Http/Controllers/AugumentData.php' => 1, // only used without a session.
        'app/Support/Http/Controllers/GetConfigurationData.php' => 1, // the "month to date" shortcut.
        'app/Support/Http/Controllers/RequestInformation.php' => 3, // only used without a session.
        'app/Support/JsonApi/Enrichments/AvailableBudgetEnrichment.php' => 2, // only used without data.
        'app/Support/JsonApi/Enrichments/BudgetLimitEnrichment.php' => 2, // only used without data.
        'app/Support/Navigation.php' => 13, // the one place that decides.
        'app/Support/ParseDateString.php' => 2, // typed words: "start of this month".
        'app/Support/Repositories/Recurring/CalculateRangeOccurrences.php' => 3, // real days.
        'app/Support/Repositories/Recurring/CalculateXOccurrences.php' => 3, // real days.
        'app/Support/Repositories/Recurring/CalculateXOccurrencesSince.php' => 3, // real days.
    ];

    public function testNobodyWorksOutAMonthByThemselves(): void
    {
        $root  = dirname(__DIR__, 4);
        $found = [];
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/app', FilesystemIterator::SKIP_DOTS)) as $file) {
            $count = 'php' === $file->getExtension() ? preg_match_all('/\b(?:startOfMonth|endOfMonth|firstOfMonth|lastOfMonth)\(/', (string) file_get_contents($file->getPathname())) : 0;
            if ($count > 0) {
                $found[substr($file->getPathname(), strlen($root) + 1)] = $count;
            }
        }
        ksort($found);
        $this->assertSame(self::CALENDAR_MONTHS, $found);
    }
}
