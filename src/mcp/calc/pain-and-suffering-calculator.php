<?php
// Port of src/scripts/calculators/pain-suffering-core.js
return ['id' => 'pain-and-suffering-calculator', 'core' => 'pain-suffering', 'name' => 'Pain and Suffering Calculator', 'url' => '/tools/pain-and-suffering-calculator/',
  'summary' => 'illustrative pain and suffering by the multiplier and per diem methods',
  'inputs' => ['medical' => [0, 1e9, 'medical bills $', 'optional' => true], 'wages' => [0, 1e9, 'lost wages $', 'optional' => true], 'low' => [0, 100, 'low multiplier', 'optional' => true], 'high' => [0, 100, 'high multiplier', 'optional' => true],
    'daily' => [0, 1e6, 'per diem rate $', 'optional' => true], 'days' => [0, 3650, 'days of recovery', 'integer' => true, 'optional' => true]],
  'compute' => function (array $v): array {
    $econ = ($v['medical'] ?: 0) + ($v['wages'] ?: 0);
    $hasMult = $econ > 0 && vp_pos($v['low']) && vp_pos($v['high']);
    $hasDiem = vp_pos($v['daily']) && vp_pos($v['days']);
    if (!$hasMult && !$hasDiem) return ['empty' => 'Enter your medical bills and lost wages with a low and high multiplier, or a per diem rate and days of recovery.'];
    $lo = min($v['low'] ?: 0, $v['high'] ?: 0); $hi = max($v['low'] ?: 0, $v['high'] ?: 0);
    $rows = [['Medical bills', 'Your entry', vp_money0($v['medical'] ?: 0)], ['Lost wages', 'Your entry', vp_money0($v['wages'] ?: 0)], ['Economic losses', 'Medical + wages', vp_money0($econ)]];
    $tiles = []; $headline = null;
    if ($hasMult) {
      array_push($rows, ['Multiplier method, low (×' . vp_str($lo) . ')', vp_money0($econ) . ' × ' . vp_str($lo), vp_money0($econ * $lo)], ['Multiplier method, high (×' . vp_str($hi) . ')', vp_money0($econ) . ' × ' . vp_str($hi), vp_money0($econ * $hi)]);
      $tiles[] = ['math-function', 'Multiplier range', vp_money0($econ * $lo) . ' to ' . vp_money0($econ * $hi), '×' . vp_str($lo) . ' to ×' . vp_str($hi) . ' on ' . vp_money0($econ)];
      $headline = ['icon' => 'scale', 'label' => 'Illustrative pain and suffering range (multiplier)', 'value' => vp_money0($econ * $lo) . ' to ' . vp_money0($econ * $hi)];
    }
    if ($hasDiem) {
      $d = $v['daily'] * $v['days'];
      $rows[] = ['Per diem method', vp_money0($v['daily']) . ' × ' . vp_str($v['days']) . ' days', vp_money0($d)];
      $tiles[] = ['calendar-event', 'Per diem total', vp_money0($d), vp_money0($v['daily']) . ' a day for ' . vp_str($v['days']) . ' days'];
      if (!$headline) $headline = ['icon' => 'scale', 'label' => 'Illustrative pain and suffering (per diem)', 'value' => vp_money0($d)];
    }
    if ($econ > 0) $tiles[] = ['receipt', 'Economic losses', vp_money0($econ), 'Medical bills plus lost wages'];
    return ['headline' => $headline, 'tiles' => $tiles,
      'notes' => ['These are teaching examples, not a prediction. No court, jury, or insurer is required to use either method.', 'Some states cap non-economic damages in certain cases, such as medical malpractice. Check your state law.'],
      'formula' => 'Multiplier method = (medical bills + lost wages) × multiplier. Per diem method = daily rate × days of recovery.',
      'table' => ['caption' => 'How the figures were built', 'head' => ['Item', 'Calculation', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
