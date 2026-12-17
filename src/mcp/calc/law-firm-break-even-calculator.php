<?php
// Port of src/scripts/calculators/break-even-core.js
return ['id' => 'law-firm-break-even-calculator', 'core' => 'break-even', 'name' => 'Law Firm Break-Even Calculator', 'url' => '/tools/law-firm-break-even-calculator/',
  'summary' => 'monthly billable hours a firm needs to cover overhead and owner pay',
  'inputs' => ['rent' => [0, 1e9, 'monthly rent $', 'optional' => true], 'salaries' => [0, 1e9, 'monthly staff salaries $', 'optional' => true], 'software' => [0, 1e9, 'monthly software $', 'optional' => true],
    'otherCosts' => [0, 1e9, 'other monthly costs $', 'optional' => true], 'ownerPay' => [0, 1e9, 'monthly owner pay $', 'optional' => true], 'rate' => [0, 1e6, 'hourly rate $'],
    'realization' => [0, 100, 'realization %', 'optional' => true], 'collection' => [0, 100, 'collection %', 'optional' => true], 'workDays' => [0, 31, 'working days a month', 'integer' => true, 'optional' => true]],
  'compute' => function (array $v): array {
    $p = fn($x) => vp_pos($x) ? $x : 0;
    $overhead = $p($v['rent']) + $p($v['salaries']) + $p($v['software']) + $p($v['otherCosts']) + $p($v['ownerPay']);
    if (!$overhead || !vp_pos($v['rate'])) return ['empty' => 'Enter your monthly costs and your hourly rate to see your break-even hours.'];
    $real = (vp_pos($v['realization']) ? min(100, $v['realization']) : 100) / 100; $coll = (vp_pos($v['collection']) ? min(100, $v['collection']) : 100) / 100;
    $wd = vp_pos($v['workDays']) ? $v['workDays'] : 21;
    $perHour = $v['rate'] * $real * $coll; $hours = $overhead / $perHour; $perDay = $hours / $wd;
    $rows = [['Monthly overhead', 'Rent, salaries, software, other, and owner pay', vp_money0($overhead)], ['Cash collected per billed hour', vp_money0($v['rate']) . ' × ' . vp_str(vp_round($real * 100)) . '% realized × ' . vp_str(vp_round($coll * 100)) . '% collected', vp_money0($perHour)], ['Billable hours to break even each month', 'Overhead ÷ cash per hour', vp_fixed($hours, 1)], ['Billable hours per working day', 'Over ' . vp_str($wd) . ' working days', vp_fixed($perDay, 1)]];
    return ['headline' => ['icon' => 'scale', 'label' => 'Billable hours to break even each month', 'value' => vp_fixed($hours, 1)], 'tiles' => [['receipt-2', 'Monthly overhead', vp_money0($overhead), 'Including owner pay'], ['clock-hour-4', 'Per working day', vp_fixed($perDay, 1), 'Billable hours'], ['report-money', 'Cash per billed hour', vp_money0($perHour), 'After realization and collection']],
      'notes' => ['Include a salary for yourself in owner pay. Otherwise the break-even point hides the cost of your own time.'], 'formula' => 'Break-even hours = monthly overhead ÷ (hourly rate × realization rate × collection rate).',
      'table' => ['caption' => 'How the break-even point is found', 'head' => ['Item', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
