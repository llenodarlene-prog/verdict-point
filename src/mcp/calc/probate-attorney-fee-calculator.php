<?php
// Port of src/scripts/calculators/probate-fee-core.js
return ['id' => 'probate-attorney-fee-calculator', 'core' => 'probate-fee', 'name' => 'Probate Attorney Fee Calculator', 'url' => '/tools/probate-attorney-fee-calculator/',
  'summary' => 'Florida presumed-reasonable or California statutory probate attorney fee for an estate value',
  'inputs' => ['state' => [null, null, 'state', 'choices' => ['florida', 'california']], 'inventory' => [0, 1e11, 'inventory value of probate assets $'], 'income' => [0, 1e11, 'income during administration, or California gains less losses $', 'optional' => true], 'grossEstate' => [0, 1e11, 'Florida gross estate for an estate tax return $', 'optional' => true]],
  'compute' => function (array $v): array {
    $PCT = [[1e6, 0.03, '3% of value from $100,000 to $1 million'], [3e6, 0.025, '2.5% from $1 million to $3 million'], [5e6, 0.02, '2% from $3 million to $5 million'], [10e6, 0.015, '1.5% from $5 million to $10 million'], [INF, 0.01, '1% above $10 million']];
    $CA = [[100000, 0.04, 'Four percent on the first $100,000'], [100000, 0.03, 'Three percent on the next $100,000'], [800000, 0.02, 'Two percent on the next $800,000'], [9000000, 0.01, 'One percent on the next $9 million'], [15000000, 0.005, 'One-half of 1 percent on the next $15 million']];
    $nonneg = fn($x) => vp_num($x) && $x >= 0;
    if ($v['state'] === 'california') {
      if (!$nonneg($v['inventory'])) return ['empty' => 'Enter the inventory appraisal value of the estate.'];
      $value = max(0, $v['inventory'] + ($v['income'] ?? 0));
      $rest = $value; $total = 0; $steps = [];
      foreach ($CA as [$size, $rate, $label]) { if ($rest <= 0) break; $slice = min($rest, $size); $steps[] = ["$label: " . vp_money0($slice) . ' × ' . vp_str($rate * 100) . '%', $slice * $rate]; $total += $slice * $rate; $rest -= $slice; }
      $overCap = max(0, $value - 25e6);
      $rows = array_merge([['Value of the estate accounted for', 'Inventory appraisal + gains and receipts − losses', vp_money0($value)]], array_map(fn($s) => [$s[0], '', vp_money0($s[1])], $steps), [['Statutory fee for ordinary services', 'Probate Code s. 10810(a)', vp_money0($total)]]);
      $notes = ['Under s. 10810(b), the value is the inventory appraisal plus gains over appraisal on sales and receipts, less losses on sales, without subtracting mortgages or other debts on estate property. Extraordinary services are compensated separately.'];
      if ($overCap) array_unshift($notes, 'For the ' . vp_money0($overCap) . ' above $25 million, s. 10810(a)(6) leaves the fee to a reasonable amount determined by the court, so it is not included.');
      return ['headline' => ['icon' => 'scale', 'label' => 'California statutory attorney fee', 'value' => vp_money0($total)], 'tiles' => [['receipt-2', 'Estate value accounted for', vp_money0($value), 'Debts are not subtracted'], ['percentage', 'Effective rate', $value > 0 ? vp_fixed($total / min($value, 25e6) * 100, 2) . '%' : 'n/a', 'Fee ÷ value up to $25 million']], 'notes' => $notes,
        'formula' => 'California Probate Code s. 10810(a): 4% of the first $100,000, 3% of the next $100,000, 2% of the next $800,000, 1% of the next $9 million, 0.5% of the next $15 million, and a court-set amount above $25 million.',
        'table' => ['caption' => 'How the California schedule adds up', 'head' => ['Step', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
    }
    if (!$nonneg($v['inventory'])) return ['empty' => 'Enter the inventory value of the probate estate assets.'];
    $value = $v['inventory'] + ($v['income'] ?? 0);
    $steps = [['First $40,000 or less (flat)', 1500]];
    if ($value > 40000) $steps[] = ['Over $40,000 up to $70,000 (additional flat)', 750];
    if ($value > 70000) $steps[] = ['Over $70,000 up to $100,000 (additional flat)', 750];
    $lower = 100000;
    foreach ($PCT as [$upper, $rate, $label]) { if ($value <= $lower) break; $slice = min($value, $upper) - $lower; $steps[] = ["$label: " . vp_money0($slice) . ' × ' . vp_str($rate * 100) . '%', $slice * $rate]; $lower = $upper; }
    $feeTotal = array_reduce($steps, fn($s, $x) => $s + $x[1], 0);
    $rows = array_merge([['Compensable value', 'Inventory value + income during administration', vp_money0($value)]], array_map(fn($s) => [$s[0], '', vp_money0($s[1])], $steps), [['Ordinary services fee presumed reasonable', 's. 733.6171(3)', vp_money0($feeTotal)]]);
    $taxFee = 0;
    if (vp_pos($v['grossEstate'])) { $g = $v['grossEstate']; $taxFee = min($g, 10e6) * 0.005 + max(0, $g - 10e6) * 0.0025; $rows[] = ['Federal estate tax return, if the attorney prepares it', '0.5% up to $10 million of the gross estate, 0.25% above (s. 733.6171(4)(e))', vp_money0($taxFee)]; }
    $total = $feeTotal + $taxFee;
    if ($taxFee) $rows[] = ['Total of the scheduled amounts', '', vp_money0($total)];
    return ['headline' => ['icon' => 'scale', 'label' => 'Florida ordinary services fee presumed reasonable', 'value' => vp_money0($feeTotal)],
      'tiles' => array_merge([['receipt-2', 'Compensable value', vp_money0($value), 'Inventory value plus income'], ['percentage', 'Effective rate', $value > 0 ? vp_fixed($feeTotal / $value * 100, 2) . '%' : 'n/a', 'Fee ÷ compensable value']], $taxFee ? [['report-money', 'Estate tax return fee', vp_money0($taxFee), 'Only if the attorney prepares it']] : []),
      'notes' => ['The schedule is presumed reasonable, not mandatory. Florida requires the attorney to disclose that there is no mandatory statutory fee, and the parties can agree to a different method. Extraordinary services, such as will contests or real estate sales, are paid separately.'],
      'formula' => 'Florida s. 733.6171(3): $1,500 up to $40,000; $750 more to $70,000; $750 more to $100,000; then 3% of the next $900,000, 2.5% to $3 million, 2% to $5 million, 1.5% to $10 million, and 1% above.',
      'table' => ['caption' => 'How the Florida schedule adds up', 'head' => ['Step', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
