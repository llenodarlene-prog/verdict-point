<?php
// Port of src/scripts/calculators/wrongful-death-core.js
return ['id' => 'wrongful-death-settlement-calculator', 'core' => 'wrongful-death', 'name' => 'Wrongful Death Settlement Calculator', 'url' => '/tools/wrongful-death-settlement-calculator/',
  'summary' => 'illustrative wrongful death scenario with lost support discounted to present value',
  'inputs' => ['annualSupport' => [0, 1e8, 'yearly support lost $', 'optional' => true], 'years' => [0, 80, 'years of support', 'integer' => true, 'optional' => true], 'discount' => [0, 100, 'discount rate %', 'optional' => true],
    'medicalFuneral' => [0, 1e9, 'medical and funeral expenses $', 'optional' => true], 'estateEarnings' => [0, 1e9, 'estate lost earnings $', 'optional' => true], 'nonEconomic' => [0, 1e10, 'survivors non-economic figure $', 'optional' => true], 'feePct' => [0, 100, 'attorney fee %', 'optional' => true]],
  'compute' => function (array $v): array {
    $pv = function ($annual, $years, $ratePct) {
      if (!vp_pos($annual) || !vp_pos($years)) return 0;
      $r = (vp_pos($ratePct) ? $ratePct : 0) / 100; $n = floor($years); $frac = $years - $n; $pv = 0;
      for ($t = 1; $t <= $n; $t++) $pv += $annual / (1 + $r) ** $t;
      if ($frac > 0) $pv += $annual * $frac / (1 + $r) ** ($n + 1);
      return $pv;
    };
    $support = $pv($v['annualSupport'], $v['years'], $v['discount']);
    $med = vp_pos($v['medicalFuneral']) ? $v['medicalFuneral'] : 0; $nonEcon = vp_pos($v['nonEconomic']) ? $v['nonEconomic'] : 0; $estate = vp_pos($v['estateEarnings']) ? $v['estateEarnings'] : 0;
    $total = $support + $med + $nonEcon + $estate;
    if (!$total) return ['empty' => 'Enter the yearly support the family lost and the number of years, or other losses, to see a scenario.'];
    $rows = [];
    if ($support) $rows[] = ['Survivors\' lost support and services', vp_money0($v['annualSupport']) . ' a year for ' . vp_str($v['years']) . ' years at a ' . vp_str($v['discount'] ?: 0) . '% discount rate (present value)', vp_money0($support)];
    if ($med) $rows[] = ['Medical and funeral expenses', 'Your figure', vp_money0($med)];
    if ($estate) $rows[] = ['Estate: lost earnings from injury to death', 'Your figure', vp_money0($estate)];
    if ($nonEcon) $rows[] = ['Survivors\' companionship and mental pain and suffering', 'Your figure; no multiplier applied', vp_money0($nonEcon)];
    $rows[] = ['Scenario total', '', vp_money0($total)];
    $fee = $total * (vp_pos($v['feePct']) ? min(100, $v['feePct']) : 0) / 100;
    if ($fee) array_push($rows, ['Less attorney fee', vp_str($v['feePct']) . '%', '−' . vp_money0($fee)], ['Scenario after fee', 'Before costs and taxes', vp_money0($total - $fee)]);
    return ['headline' => ['icon' => 'scale', 'label' => 'Illustrative wrongful death scenario', 'value' => vp_money0($total)],
      'tiles' => array_merge([['receipt-2', 'Lost support (present value)', vp_money0($support), $v['years'] ? vp_str($v['years']) . ' years' : 'Not entered'], ['report-money', 'Undiscounted support', vp_money0((vp_pos($v['annualSupport']) ? $v['annualSupport'] : 0) * (vp_pos($v['years']) ? $v['years'] : 0)), 'Before present value']], $fee ? [['wallet', 'After fee', vp_money0($total - $fee), vp_str($v['feePct']) . '% fee']] : []),
      'notes' => ['In Florida, s. 768.21 lists who can recover what. A surviving spouse can recover for lost companionship, protection, and mental pain and suffering; minor children for lost parental companionship, instruction, and guidance; and parents of a minor child for mental pain and suffering. Wrongful death actions generally must be filed within two years (s. 95.11(5)(e)).'],
      'formula' => 'Lost support is discounted to present value: the sum of yearly support ÷ (1 + rate)^year. The other lines are figures you enter.',
      'table' => ['caption' => 'How the scenario adds up', 'head' => ['Item', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
