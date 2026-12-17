<?php
// Port of src/scripts/calculators/garnishment-core.js
return ['id' => 'wage-garnishment-calculator', 'core' => 'garnishment', 'name' => 'Wage Garnishment Calculator', 'url' => '/tools/wage-garnishment-calculator/',
  'summary' => 'federal maximum wage garnishment for one pay period (ordinary debt, support order or federal student loan)',
  'inputs' => ['disposable' => [0, 1e8, 'disposable earnings for the pay period $'], 'period' => [null, null, 'pay period', 'choices' => ['weekly', 'biweekly', 'semimonthly', 'monthly']], 'debt' => [null, null, 'debt type', 'choices' => ['ordinary', 'support', 'student']],
    'family' => [null, null, 'support order: supporting another spouse or child', 'type' => 'bool'], 'arrears' => [null, null, 'support order: more than 12 weeks in arrears', 'type' => 'bool']],
  'compute' => function (array $v): array {
    $FLOOR = ['weekly' => 217.5, 'biweekly' => 435, 'semimonthly' => 471.25, 'monthly' => 942.5];
    $LABEL = ['weekly' => 'weekly', 'biweekly' => 'every two weeks', 'semimonthly' => 'twice a month', 'monthly' => 'monthly'];
    if (!vp_pos($v['disposable'])) return ['empty' => 'Enter your disposable earnings for one pay period.'];
    $d = $v['disposable']; $p = isset($FLOOR[$v['period']]) ? $v['period'] : 'weekly';
    if ($v['debt'] === 'support') { $pc = ($v['family'] ? 50 : 60) + ($v['arrears'] ? 5 : 0); $r = ['max' => $d * $pc / 100, 'how' => "$pc% of disposable earnings for a support order"]; }
    elseif ($v['debt'] === 'student') $r = ['max' => $d * 0.15, 'how' => '15% of disposable earnings for defaulted federal student loans'];
    else { $a = $d * 0.25; $b = max(0, $d - $FLOOR[$p]); $r = ['max' => min($a, $b), 'how' => $a <= $b ? '25% of disposable earnings' : 'Disposable earnings above ' . vp_money2($FLOOR[$p]) . " (30 × \$7.25, {$LABEL[$p]})", 'a' => $a, 'b' => $b, 'p' => $p]; }
    $rows = [['Disposable earnings', 'Your entry', vp_money2($d)]];
    if (isset($r['a'])) array_push($rows, ['25% of disposable earnings', 'Test 1', vp_money2($r['a'])], ['Earnings above ' . vp_money2($FLOOR[$r['p']]), 'Test 2', vp_money2($r['b'])]);
    array_push($rows, ['Federal maximum garnishment', $r['how'], vp_money2($r['max'])], ['Left after garnishment', '', vp_money2($d - $r['max'])]);
    return ['headline' => ['icon' => 'wallet', 'label' => 'Most that can be garnished this pay period (federal limit)', 'value' => vp_money2($r['max'])],
      'tiles' => [['cash', 'Take-home after garnishment', vp_money2($d - $r['max']), 'Of your disposable earnings'], ['scale', 'Limit applied', $r['how'], 'Federal rule']],
      'notes' => ['Many states set lower limits or protect more income. The lower state limit applies.', 'These limits do not apply to some bankruptcy court orders or to state or federal tax debts.'],
      'formula' => 'Ordinary debts: the lesser of 25% of disposable earnings or disposable earnings minus 30 × $7.25 for the pay period.',
      'table' => ['caption' => 'Garnishment limit', 'head' => ['Item', 'Rule', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
