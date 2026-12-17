<?php
// Port of src/scripts/calculators/contract-review-cost-core.js
return ['id' => 'contract-review-cost-calculator', 'core' => 'contract-review-cost', 'name' => 'Contract Review Cost Calculator', 'url' => '/tools/contract-review-cost-calculator/',
  'summary' => 'compares hourly, flat-fee and software-assisted contract review costs',
  'inputs' => ['contracts' => [0, 1e6, 'contracts'], 'hours' => [0, 1e4, 'hours per contract'], 'rate' => [0, 1e5, 'hourly rate $'], 'flatFee' => [0, 1e7, 'flat fee per contract $', 'optional' => true],
    'timeSaved' => [0, 100, 'time saved by software %', 'optional' => true], 'toolCost' => [0, 1e9, 'software cost $', 'optional' => true]],
  'compute' => function (array $v): array {
    if (!vp_pos($v['contracts']) || !vp_pos($v['hours']) || !vp_pos($v['rate'])) return ['empty' => 'Enter the number of contracts, hours per contract, and the hourly rate.'];
    $hourly = $v['contracts'] * $v['hours'] * $v['rate'];
    $flat = vp_pos($v['flatFee']) ? $v['contracts'] * $v['flatFee'] : null;
    $cut = (vp_pos($v['timeSaved']) ? min(100, $v['timeSaved']) : 0) / 100;
    $tc = vp_pos($v['toolCost']) ? $v['toolCost'] : 0;
    $tool = $cut || vp_pos($v['toolCost']) ? $v['contracts'] * $v['hours'] * (1 - $cut) * $v['rate'] + $tc : null;
    $options = array_merge([['Hourly review', $hourly]], $flat !== null ? [['Flat fee per contract', $flat]] : [], $tool !== null ? [['Software-assisted review', $tool]] : []);
    $best = array_reduce(array_slice($options, 1), fn($a, $b) => $b[1] < $a[1] ? $b : $a, $options[0]);
    $rows = [['Hourly review', vp_str($v['contracts']) . ' × ' . vp_str($v['hours']) . ' hours × ' . vp_money0($v['rate']), vp_money0($hourly)]];
    if ($flat !== null) $rows[] = ['Flat fee per contract', vp_str($v['contracts']) . ' × ' . vp_money0($v['flatFee']), vp_money0($flat)];
    if ($tool !== null) $rows[] = ['Software-assisted review', 'Hours cut ' . vp_str(vp_round($cut * 100)) . '%, plus ' . vp_money0($tc) . ' for the tool', vp_money0($tool)];
    $rows[] = ['Lowest-cost option', 'Smallest total above', $best[0]];
    return ['headline' => ['icon' => 'file-invoice', 'label' => 'Hourly review cost', 'value' => vp_money0($hourly)],
      'tiles' => array_merge([['coin', 'Cost per contract', vp_money0($hourly / $v['contracts']), 'Hourly review'], ['scale', 'Lowest-cost option', $best[0], vp_money0($best[1])]], count($options) > 1 ? [['report-money', 'Difference', vp_money0($hourly - $best[1]), 'Hourly vs lowest']] : []),
      'notes' => ['Hours per contract depend on length, risk, and whether you start from your own template or the other side\'s paper. Time savings from software are your own estimate.'],
      'formula' => 'Hourly cost = contracts × hours per contract × rate. Software cost = hours × (1 − time saved) × rate + tool cost.',
      'table' => ['caption' => 'Contract review cost comparison', 'head' => ['Option', 'Basis', 'Total'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
