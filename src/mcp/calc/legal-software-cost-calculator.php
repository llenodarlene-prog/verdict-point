<?php
// Port of src/scripts/calculators/legal-software-cost-core.js
$LS_INPUTS = ['users' => [1, 10000, 'users', 'integer' => true], 'months' => [1, 120, 'months to compare', 'integer' => true], 'hourValue' => [0, 1e5, 'value of one hour saved $', 'optional' => true]];
foreach (['a', 'b', 'c'] as $o) $LS_INPUTS += ["$o.perUser" => [0, 1e5, "option $o price per user per month $", 'optional' => $o !== 'a'], "$o.flat" => [0, 1e7, "option $o flat monthly fees $", 'optional' => true], "$o.setup" => [0, 1e8, "option $o one-time setup $", 'optional' => true], "$o.hoursSaved" => [0, 1e3, "option $o hours saved per user per month", 'optional' => true]];
return ['id' => 'legal-software-cost-calculator', 'core' => 'legal-software-cost', 'name' => 'Legal Software Cost Calculator', 'url' => '/tools/legal-software-cost-calculator/',
  'summary' => 'compares up to three legal software options (a, b, c) on total cost over a period, with optional return on time saved',
  'inputs' => $LS_INPUTS,
  'compute' => function (array $v): array {
    if ($v['users'] === null || $v['months'] === null) return ['empty' => 'Enter your users and months, then at least one option price.'];
    $ready = array_values(array_filter(['a', 'b', 'c'], fn($o) => $v["$o.perUser"] !== null));
    if (!$ready) return ['empty' => 'Enter a price per user for at least one option.'];
    $res = [];
    foreach ($ready as $o) { $monthly = $v["$o.perUser"] * $v['users'] + ($v["$o.flat"] ?? 0); $setup = $v["$o.setup"] ?? 0; $total = $monthly * $v['months'] + $setup; $res[$o] = ['monthly' => $monthly, 'firstYear' => $monthly * min(12, $v['months']) + $setup, 'total' => $total, 'perUserMonth' => $total / $v['months'] / $v['users']]; }
    $sorted = $ready; usort($sorted, fn($x, $y) => $res[$x]['total'] <=> $res[$y]['total']);
    $best = $sorted[0]; $worst = $sorted[count($sorted) - 1];
    $name = fn($o) => 'Option ' . strtoupper($o);
    $roi = [];
    foreach ($ready as $o) if (vp_pos($v['hourValue']) && vp_pos($v["$o.hoursSaved"])) { $value = $v["$o.hoursSaved"] * $v['users'] * $v['months'] * $v['hourValue']; $net = $value - $res[$o]['total']; $roi[$o] = ['value' => $value, 'net' => $net, 'pct' => $res[$o]['total'] > 0 ? $net / $res[$o]['total'] * 100 : null]; }
    $m = vp_str($v['months']);
    return [
      'headline' => ['icon' => 'cash', 'label' => "Lowest total over $m months", 'value' => $name($best) . ': ' . vp_money0($res[$best]['total'])],
      'tiles' => [['calendar-check', $name($best) . ' per month', vp_money0($res[$best]['monthly']), vp_str($v['users']) . ' users plus flat fees'], ['report-money', 'First-year cost', vp_money0($res[$best]['firstYear']), 'Includes one-time setup'], ['users', 'Cost per user per month', vp_money2($res[$best]['perUserMonth']), 'Over the whole period, setup spread in'], ['scale', 'Gap to the highest option', count($ready) > 1 ? vp_money0($res[$worst]['total'] - $res[$best]['total']) : 'Add another option', count($ready) > 1 ? $name($worst) . ' costs more over the period' : '']],
      'table' => ['caption' => 'Option comparison', 'head' => array_merge(['Option', 'Per month', 'First year', "$m-month total", 'Per user per month'], $roi ? ['Value of time saved', 'Net return', 'Return on cost'] : []),
        'rows' => array_map(fn($o) => array_merge([$name($o), vp_money0($res[$o]['monthly']), vp_money0($res[$o]['firstYear']), vp_money0($res[$o]['total']), vp_money2($res[$o]['perUserMonth'])], $roi ? (isset($roi[$o]) ? [vp_money0($roi[$o]['value']), vp_money0($roi[$o]['net']), $roi[$o]['pct'] === null ? 'n/a' : vp_pctfmt($roi[$o]['pct'], 0)] : ['Not entered', '', '']) : []), $ready)],
      'roi' => (object) $roi,
      'formula' => 'Monthly cost = price per user × users + flat monthly fees. Total = monthly cost × months + one-time setup. Cost per user per month = total ÷ months ÷ users.' . ($roi ? ' Value of time saved = hours saved per user per month × users × months × value of an hour. Net return = value − total cost. Return on cost = net return ÷ total cost.' : ''),
      'summary' => array_map(fn($o) => $name($o) . ': ' . vp_money0($res[$o]['monthly']) . ' a month, ' . vp_money0($res[$o]['total']) . " over $m months" . (isset($roi[$o]) ? '; net return ' . vp_money0($roi[$o]['net']) . ' on your time-saved estimate' : ''), $ready),
      'results' => $res,
    ];
  }];
