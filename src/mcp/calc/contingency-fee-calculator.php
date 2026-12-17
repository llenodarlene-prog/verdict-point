<?php
// Port of src/scripts/calculators/contingency-fee-core.js
return ['id' => 'contingency-fee-calculator', 'core' => 'contingency-fee', 'name' => 'Contingency Fee Calculator', 'url' => '/tools/contingency-fee-calculator/',
  'summary' => 'attorney contingency fee and net to the client, with costs taken out before or after the fee',
  'inputs' => ['gross' => [0, 1e10, 'gross settlement or award $'], 'feePct' => [0, 100, 'contingency fee %'], 'method' => [null, null, 'when costs are taken out', 'choices' => ['before', 'after']],
    'costs' => [0, 1e10, 'case costs advanced $', 'optional' => true], 'liens' => [0, 1e10, 'liens and other payments $', 'optional' => true]],
  'compute' => function (array $v): array {
    $nf = fn($x, $d) => (vp_neg((float) $x) ? '-' : '') . vp_group((float) $x, 0, $d);
    $breakdown = function ($gross, $feePct, $method, $costs, $liens) {
      $base = $method === 'before' ? max($gross - $costs, 0) : $gross;
      $fee = $base * $feePct / 100; $net = $gross - $fee - $costs - $liens;
      return ['base' => $base, 'fee' => $fee, 'costs' => $costs, 'liens' => $liens, 'net' => $net, 'netShare' => $gross > 0 ? $net / $gross * 100 : null, 'feeShare' => $gross > 0 ? $fee / $gross * 100 : null];
    };
    if ($v['gross'] === null || $v['feePct'] === null) return ['empty' => 'Enter the gross settlement and the fee percentage to see the breakdown.'];
    $method = $v['method'] ?: 'before';
    $costs = $v['costs'] ?? 0; $liens = $v['liens'] ?? 0;
    $r = $breakdown($v['gross'], $v['feePct'], $method, $costs, $liens);
    $other = $breakdown($v['gross'], $v['feePct'], $method === 'before' ? 'after' : 'before', $costs, $liens);
    return [
      'headline' => ['icon' => 'wallet', 'label' => 'Estimated amount to the client', 'value' => vp_money2($r['net'])],
      'tiles' => [
        ['scale', 'Attorney fee', vp_money2($r['fee']), $nf($v['feePct'], 2) . '% of ' . vp_money2($r['base'])],
        ['receipt', 'Costs and liens repaid', vp_money2($r['costs'] + $r['liens']), 'Paid from the recovery'],
        ['percentage', 'Client share of the gross', $r['netShare'] === null ? 'Not available' : $nf($r['netShare'], 1) . '%', 'Net to client ÷ gross'],
        ['arrows-left-right', 'Difference from the other method', vp_money2(abs($other['net'] - $r['net'])), 'Costs taken out ' . ($method === 'before' ? 'after' : 'before') . ' the fee would ' . ($other['net'] > $r['net'] ? 'raise' : 'lower') . ' the client net'],
      ],
      'table' => ['caption' => 'Settlement breakdown', 'head' => ['Item', 'Amount'], 'rows' => [['Gross recovery', vp_money2($v['gross'])], ['Fee base', vp_money2($r['base'])], ['Attorney fee', '−' . vp_money2($r['fee'])], ['Case costs', '−' . vp_money2($r['costs'])], ['Liens and other payments', '−' . vp_money2($r['liens'])], ['Net to client', vp_money2($r['net'])]]],
      'formula' => 'Fee base = gross minus costs when costs come out first, or the full gross when they come out after. Attorney fee = fee base × fee percentage. Net to client = gross − fee − costs − liens.',
      'summary' => ['Gross ' . vp_money2($v['gross']) . ', fee ' . $nf($v['feePct'], 2) . "% with costs taken out $method the fee", 'Attorney fee ' . vp_money2($r['fee']) . ', costs ' . vp_money2($r['costs']) . ', liens ' . vp_money2($r['liens']), 'Net to client ' . vp_money2($r['net'])],
      'results' => ['r' => $r, 'other' => $other],
    ];
  }];
