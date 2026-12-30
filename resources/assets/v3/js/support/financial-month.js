/*
 * financial-month.js
 * Copyright (c) 2026, part of a fork of Firefly III
 *
 * This file is part of Firefly III (https://github.com/firefly-iii).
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

/**
 * The browser side of FinancialMonth.php. "FM20" is a financial month from the 20th to the 19th. Returns null for any
 * other view range, such as "1M", which is a calendar month.
 */
export function financialMonthStart(viewRange) {
    const match = /^FM([1-9]|1\d|2[0-8])$/.exec(viewRange);
    return null === match ? null : parseInt(match[1]);
}

/**
 * The financial month that contains this date, or the one that is "shift" financial months away from it.
 */
export function financialMonth(date, startDay, shift = 0) {
    const month = date.getMonth() + shift - (date.getDate() < startDay ? 1 : 0);
    return {
        start: new Date(date.getFullYear(), month, startDay, 0, 0, 0, 0),
        end: new Date(date.getFullYear(), month + 1, startDay - 1, 23, 59, 59, 999),
    };
}
