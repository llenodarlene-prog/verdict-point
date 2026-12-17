<?php
// Port of src/scripts/calculators/overtime-core.js
return ['id' => 'overtime-calculator', 'core' => 'overtime', 'name' => 'Overtime Calculator', 'url' => '/tools/overtime-calculator/',
  'summary' => 'weekly overtime pay under the federal FLSA rule or California daily and double-time rules',
  'inputs' => ['rate' => [0, 1e5, 'regular hourly rate $'], 'mode' => [null, null, 'rule set', 'choices' => ['federal', 'california']], 'week' => [0, 168, 'total hours this workweek (federal)', 'optional' => true],
    'days' => [null, null, 'hours for each day, comma separated (California)', 'type' => 'text', 'max_length' => 80, 'optional' => true, 'sample' => ['8,8,8,8,8', '10,10,10,10,10', '9,12,8,8,8,6,4', '13,8,8,8,8,8,9', '7.5, 8.5, 9, 11, 12.5', '8 8 8 8 8 8 8', '6;6;6', '12,12,12,12', '25,8,abc,9', '']]],
  'compute' => function (array $v): array {
    $h = fn($n) => vp_str(vp_round($n * 100) / 100) . ' h';
    if (!vp_pos($v['rate'])) return ['empty' => 'Enter your regular hourly rate and your hours.'];
    $dt = 0;
    if ($v['mode'] === 'california') {
      $d = array_slice(array_values(array_filter(array_map('vp_js_number', preg_split('/[,;\s]+/', (string) ($v['days'] ?: '')) ?: []), fn($n) => is_finite($n) && $n >= 0 && $n <= 24)), 0, 7);
      if (!$d) return ['empty' => 'Enter your hours for each day, separated by commas, for California mode.'];
      $reg = 0; $ot = 0;
      $allPos = count(array_filter($d, fn($x) => $x > 0)) === count($d);
      foreach ($d as $i => $hrs) {
        if ($i === 6 && count($d) === 7 && $allPos) { $ot += min($hrs, 8); $dt += max(0, $hrs - 8); continue; }
        $reg += min($hrs, 8); $ot += max(0, min($hrs, 12) - 8); $dt += max(0, $hrs - 12);
      }
      $weekly = max(0, $reg - 40); $reg -= $weekly; $ot += $weekly;
    } else {
      if (!vp_pos($v['week'])) return ['empty' => 'Enter the total hours you worked this workweek.'];
      $reg = min($v['week'], 40); $ot = max(0, $v['week'] - 40);
    }
    $regPay = $reg * $v['rate']; $otPay = $ot * $v['rate'] * 1.5; $dtPay = $dt * $v['rate'] * 2; $total = $regPay + $otPay + $dtPay;
    $rows = [['Regular hours', $h($reg) . ' × ' . vp_money2($v['rate']), vp_money2($regPay)], ['Overtime hours (1.5x)', $h($ot) . ' × ' . vp_money2($v['rate'] * 1.5), vp_money2($otPay)]];
    if ($v['mode'] === 'california') $rows[] = ['Double-time hours (2x)', $h($dt) . ' × ' . vp_money2($v['rate'] * 2), vp_money2($dtPay)];
    $rows[] = ['Total gross pay', '', vp_money2($total)];
    return ['headline' => ['icon' => 'clock-hour-4', 'label' => 'Overtime and double-time pay', 'value' => vp_money2($otPay + $dtPay)],
      'tiles' => [['cash', 'Total gross pay', vp_money2($total), 'Before taxes'], ['clock-check', 'Overtime hours', $h($ot + $dt), $v['mode'] === 'california' ? $h($ot) . ' at 1.5x, ' . $h($dt) . ' at 2x' : 'Hours over 40 at 1.5x'], ['coin', 'Overtime rate', vp_money2($v['rate'] * 1.5), 'Time and a half']],
      'notes' => ['This uses your regular hourly rate. Under the FLSA, the regular rate includes most other pay, such as nondiscretionary bonuses, which can raise the overtime rate.', 'Exempt employees, such as many salaried professionals, are not owed overtime. Other states have their own rules.'],
      'formula' => $v['mode'] === 'california' ? 'California: hours over 8 to 12 in a day at 1.5x, over 12 at 2x; seventh consecutive day first 8 hours at 1.5x, rest at 2x; other hours over 40 a week at 1.5x.' : 'Federal: overtime pay = hours over 40 × regular rate × 1.5.',
      'table' => ['caption' => 'Pay for this workweek', 'head' => ['Item', 'Calculation', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
