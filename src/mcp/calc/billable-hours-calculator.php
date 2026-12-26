<?php
// Port of src/scripts/calculators/billable-hours-core.js, as tests/support/mcp-adapters.mjs (billableHours) calls it
return ['id' => 'billable-hours-calculator', 'core' => 'adapter:billableHours', 'name' => 'Billable Hours Calculator', 'url' => '/tools/billable-hours-calculator/',
  'summary' => 'four tools: time (round minutes to a billing increment and value them), target (annual billable hours pace), metrics (utilization, billed and collected value), revenue (illustrative annual firm billable, billed and collected revenue with a utilization scenario table)',
  'inputs' => ['tool' => [null, null, 'which tool', 'choices' => ['time', 'target', 'metrics', 'revenue']],
    'minutes' => [0, 1440, 'time: minutes worked', 'optional' => true], 'increment' => [0, 60, 'time: billing increment in minutes, 0 for exact (default 6)', 'integer' => true, 'optional' => true],
    'rounding' => [null, null, 'time: rounding method (default up)', 'choices' => ['exact', 'up', 'nearest', 'down'], 'optional' => true], 'rate' => [0, 10000, 'time or metrics: hourly rate $', 'optional' => true],
    'annualTarget' => [1, 4000, 'target: annual billable hour target', 'optional' => true], 'completedHours' => [0, 4000, 'target: hours completed so far', 'optional' => true],
    'workingWeeks' => [1, 52, 'target or revenue: working weeks in the year', 'optional' => true], 'completedWeeks' => [0, 52, 'target: weeks completed', 'optional' => true], 'workdaysPerWeek' => [1, 7, 'target: workdays per week', 'optional' => true],
    'totalWorkHours' => [0, 10000, 'metrics: total work hours', 'optional' => true], 'billableHours' => [0, 10000, 'metrics: billable hours', 'optional' => true],
    'realization' => [0, 100, 'metrics or revenue: realization rate % (default 100)', 'optional' => true], 'collection' => [0, 100, 'metrics or revenue: collection rate % (default 100)', 'optional' => true],
    'attorneys' => [1, 5000, 'revenue: number of attorneys', 'integer' => true, 'optional' => true], 'weeklyHours' => [1, 100, 'revenue: available hours per attorney per week', 'optional' => true], 'utilization' => [0, 100, 'revenue: billable utilization rate %', 'optional' => true]],
  'compute' => function (array $v): array {
    $cents = fn($x) => vp_round($x * 100);
    $ge1 = fn($x) => vp_num($x) && $x >= 1;
    if ($v['tool'] === 'target') {
      if (!$ge1($v['annualTarget']) || !$ge1($v['workingWeeks']) || !$ge1($v['workdaysPerWeek'])) return ['empty' => 'Enter the annual target, working weeks, and workdays per week.'];
      $annual = $v['annualTarget']; $done = $v['completedHours'] ?? 0; $weeks = $v['workingWeeks']; $doneWeeks = min($v['completedWeeks'] ?? 0, $weeks); $wd = $v['workdaysPerWeek'];
      $weekly = $annual / $weeks;
      $hoursRemaining = max($annual - $done, 0); $weeksRemaining = max($weeks - $doneWeeks, 0);
      $expected = $weekly * $doneWeeks; $pace = $done - $expected;
      $reqW = null; $reqD = null;
      if ($hoursRemaining == 0) $status = 'met';
      elseif ($weeksRemaining == 0) $status = 'short';
      else { $reqW = $hoursRemaining / $weeksRemaining; $reqD = $reqW / $wd; $status = abs($pace) < 0.005 ? 'on' : ($pace > 0 ? 'ahead' : 'behind'); }
      return ['target' => ['monthlyTarget' => $annual / 12, 'weeklyTarget' => $weekly, 'dailyTarget' => $weekly / $wd, 'hoursRemaining' => $hoursRemaining, 'weeksRemaining' => $weeksRemaining,
        'requiredWeeklyPace' => $reqW, 'requiredDailyPace' => $reqD, 'expectedHoursToDate' => $expected, 'paceDifference' => $pace, 'progressPercent' => min($done / $annual * 100, 100), 'status' => $status]];
    }
    if ($v['tool'] === 'revenue') {
      if (!$ge1($v['attorneys']) || !vp_num($v['rate']) || !$ge1($v['weeklyHours']) || !$ge1($v['workingWeeks']) || !vp_num($v['utilization'])) return ['empty' => 'Enter attorneys, hourly rate, weekly hours, working weeks, and utilization.'];
      $att = $v['attorneys']; $wh = $v['weeklyHours']; $wk = $v['workingWeeks']; $u0 = $v['utilization']; $re = $v['realization'] ?? 100; $co = $v['collection'] ?? 100; $rc = $cents($v['rate']);
      $model = function ($u) use ($att, $wh, $wk, $re, $co, $rc) {
        $ap = $wh * $wk; $bp = $ap * $u / 100; $bh = $bp * $att; $sc = $bh * $rc; $bc = $sc * $re / 100; $cc = $bc * $co / 100;
        return ['utilization' => $u, 'availablePerAttorney' => $ap, 'availableHours' => $ap * $att, 'billablePerAttorney' => $bp, 'billableHours' => $bh,
          'standardRevenue' => vp_round($sc) / 100, 'billedRevenue' => vp_round($bc) / 100, 'collectedRevenue' => vp_round($cc) / 100, 'collectedPerAttorney' => vp_round($cc / $att) / 100];
      };
      $base = $model($u0);
      $levels = [];
      foreach ([$u0 - 10, $u0 - 5, $u0, $u0 + 5, $u0 + 10] as $u) { $u = min(100, max(0, $u)); if (!in_array($u, $levels, false)) $levels[] = $u; }
      $scen = array_map(function ($u) use ($model, $base) { $m = $model($u); return ['utilization' => $u, 'billableHours' => $m['billableHours'], 'collectedRevenue' => $m['collectedRevenue'], 'change' => vp_round(($m['collectedRevenue'] - $base['collectedRevenue']) * 100) / 100]; }, $levels);
      $per = vp_round($wh * $wk / 100 * $att * $rc * $re / 100 * $co / 100) / 100;
      return ['revenue' => $base + ['scenarios' => $scen, 'perPoint' => $per]];
    }
    if ($v['tool'] === 'metrics') {
      $b = $v['billableHours']; $total = $v['totalWorkHours']; $rate = $v['rate'];
      if (!vp_num($b)) return ['empty' => 'Enter billable hours, with total work hours or an hourly rate.'];
      $r = ['utilizationRate' => null, 'recordedValue' => null, 'billedValue' => null, 'collectedValue' => null, 'effectiveCollectedRate' => null, 'overallYield' => null];
      if (vp_num($total) && $total > 0) $r['utilizationRate'] = $b / $total * 100;
      if (vp_num($rate)) {
        $rec = $b * $cents($rate); $billed = $rec * ($v['realization'] ?? 100) / 100; $coll = $billed * ($v['collection'] ?? 100) / 100;
        $r['recordedValue'] = vp_round($rec) / 100; $r['billedValue'] = vp_round($billed) / 100; $r['collectedValue'] = vp_round($coll) / 100;
        $r['effectiveCollectedRate'] = $b > 0 ? vp_round($coll / $b) / 100 : null;
        $r['overallYield'] = $rec > 0 ? $coll / $rec * 100 : null;
      }
      return ['metrics' => $r];
    }
    if (!vp_num($v['minutes'])) return ['empty' => 'Enter the minutes worked.'];
    $inc = (int) ($v['increment'] ?? 6); $method = $v['rounding'] ?: 'up'; $rate = $v['rate'];
    $minutes = (int) max(0, vp_round($v['minutes']));
    $exact = $method === 'exact' || !$inc;
    $rounded = $minutes;
    if (!$exact && $minutes % $inc !== 0) {
      $units = intdiv($minutes, $inc); $rem = $minutes % $inc;
      $rounded = $method === 'down' ? $units * $inc : ($method === 'nearest' ? ($rem * 2 >= $inc ? $units + 1 : $units) * $inc : ($units + 1) * $inc);
    }
    $hasRate = vp_num($rate) && is_finite((float) $rate);
    $rc = $hasRate ? $cents($rate) : null;
    $ev = $hasRate ? vp_round($minutes * $rc / 60) : null; $est = $hasRate ? vp_round($rounded * $rc / 60) : null;
    return ['time' => ['exact' => $exact, 'totalMinutes' => $minutes, 'exactHours' => $minutes / 60, 'roundedMinutes' => $rounded, 'billableHours' => $rounded / 60,
      'exactValue' => $hasRate ? $ev / 100 : null, 'estimatedValue' => $hasRate ? $est / 100 : null, 'minuteDifference' => $rounded - $minutes, 'valueDifference' => $hasRate ? ($est - $ev) / 100 : null]];
  }];
