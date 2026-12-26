<?php
// Port of src/scripts/calculators/legal-deadline-core.js date arithmetic, shared by the deadline and EEOC calculators.
// Dates are whole UTC day numbers, as in the browser engine.
declare(strict_types=1);

const VP_WEEKDAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
const VP_MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

// "YYYY-MM-DD" to a day number, or null outside real dates from 1990 to 2100.
function vp_dl_parse($text, int $lo = 1990, int $hi = 2100): ?int {
    if (!is_string($text) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', trim($text), $m)) return null;
    [$y, $mo, $d] = [(int) $m[1], (int) $m[2], (int) $m[3]];
    if (!checkdate($mo, $d, $y) || $y < $lo || $y > $hi) return null;
    return intdiv(gmmktime(0, 0, 0, $mo, $d, $y), 86400);
}
function vp_dl_daynum(int $y, int $m0, int $d): int { return intdiv(gmmktime(0, 0, 0, $m0 + 1, $d, $y), 86400); }
function vp_dl_iso(int $n): string { return gmdate('Y-m-d', $n * 86400); }
function vp_dl_dow(int $n): int { return (int) gmdate('w', $n * 86400); }
function vp_dl_long(int $n): string { $t = $n * 86400; return VP_WEEKDAYS[(int) gmdate('w', $t)] . ', ' . VP_MONTHS[(int) gmdate('n', $t) - 1] . ' ' . gmdate('j, Y', $t); }
function vp_dl_year(int $n): int { return (int) gmdate('Y', $n * 86400); }

function vp_dl_nth(int $y, int $m, int $dow, int $n): int {
    if ($n > 0) { $first = vp_dl_daynum($y, $m, 1); return $first + (($dow - vp_dl_dow($first) + 7) % 7) + ($n - 1) * 7; }
    $last = vp_dl_daynum($y, $m + 1, 0); return $last - ((vp_dl_dow($last) - $dow + 7) % 7);
}

// Federal legal public holidays under 5 U.S.C. 6103, with Saturday and Sunday observance.
function vp_dl_holidays(int $year): array {
    static $cache = [];
    if (isset($cache[$year])) return $cache[$year];
    $f = fn($m, $d) => vp_dl_daynum($year, $m, $d);
    $list = [["New Year's Day", $f(0, 1)], ['Birthday of Martin Luther King, Jr.', vp_dl_nth($year, 0, 1, 3)], ["Washington's Birthday", vp_dl_nth($year, 1, 1, 3)], ['Memorial Day', vp_dl_nth($year, 4, 1, -1)]];
    if ($year >= 2021) $list[] = ['Juneteenth National Independence Day', $f(5, 19)];
    array_push($list, ['Independence Day', $f(6, 4)], ['Labor Day', vp_dl_nth($year, 8, 1, 1)], ['Columbus Day', vp_dl_nth($year, 9, 1, 2)], ['Veterans Day', $f(10, 11)], ['Thanksgiving Day', vp_dl_nth($year, 10, 4, 4)], ['Christmas Day', $f(11, 25)]);
    return $cache[$year] = array_map(function ($h) { $dow = vp_dl_dow($h[1]); return ['name' => $h[0], 'date' => $h[1], 'observed' => $dow === 6 ? $h[1] - 1 : ($dow === 0 ? $h[1] + 1 : $h[1])]; }, $list);
}
function vp_dl_holiday_on(int $n): ?string {
    $year = vp_dl_year($n);
    foreach ([$year - 1, $year, $year + 1] as $y) foreach (vp_dl_holidays($y) as $h) if ($h['observed'] === $n) return $h['observed'] === $h['date'] ? $h['name'] : "{$h['name']} (observed)";
    return null;
}
function vp_dl_reason(int $n, bool $holidays): ?string {
    $dow = vp_dl_dow($n);
    if ($dow === 6) return 'Saturday';
    if ($dow === 0) return 'Sunday';
    return $holidays ? vp_dl_holiday_on($n) : null;
}

function vp_dl_calculate(int $start, int $days, string $direction = 'forward', string $mode = 'calendar', bool $includeStart = false, string $adjust = 'roll', bool $holidays = true): array {
    $step = $direction === 'backward' ? -1 : 1;
    $why = fn($n) => vp_dl_reason($n, $holidays);
    $steps = [['date' => $start, 'kind' => 'start']];
    $cur = $start; $counted = 0;
    if ($mode === 'calendar') {
        if ($includeStart && $days > 0) $counted = 1;
        while ($counted < $days) { $cur += $step; $counted++; }
    } else {
        if ($includeStart && $days > 0 && !$why($start)) $counted = 1;
        while ($counted < $days) {
            $cur += $step;
            $reason = $why($cur);
            if ($reason) $steps[] = ['date' => $cur, 'kind' => 'skip', 'note' => $reason]; else $counted++;
        }
    }
    $lastCounted = $cur; $rolled = 0;
    if ($adjust === 'roll') {
        while ($r = $why($cur)) { $steps[] = ['date' => $cur, 'kind' => 'roll', 'note' => "Last day falls on $r; moved " . ($step > 0 ? 'forward' : 'back')]; $rolled++; $cur += $step; }
    }
    return ['deadline' => $cur, 'lastCounted' => $lastCounted, 'rolled' => $rolled > 0, 'rolledDays' => $rolled, 'landsOnExcluded' => $why($cur), 'calendarSpan' => abs($cur - $start), 'steps' => $steps];
}
