<?php
// Port of src/scripts/calculators/prejudgment-core.js
return ['id' => 'prejudgment-interest-calculator', 'core' => 'prejudgment', 'name' => 'Prejudgment Interest Calculator', 'url' => '/tools/prejudgment-interest-calculator/',
  'summary' => 'simple or annually compounded prejudgment interest on a claim between two dates at a rate you enter',
  'inputs' => ['principal' => [0, 1e11, 'claim amount $'], 'rate' => [0, 100, 'annual rate %'], 'method' => [null, null, 'method', 'choices' => ['simple', 'compound']], 'start' => [null, null, 'interest start date', 'type' => 'date'], 'end' => [null, null, 'interest end date', 'type' => 'date']],
  'compute' => function (array $v): array {
    if (!vp_pos($v['principal']) || !vp_pos($v['rate']) || !$v['start'] || !$v['end']) return ['empty' => 'Enter the claim amount, the annual rate, and the start and end dates.'];
    $s = vp_utc_ms($v['start']); $e = vp_utc_ms($v['end']);
    $n = $s !== null && $e !== null ? vp_round(($e - $s) / 86400000) : NAN;
    if (!($n > 0)) return ['empty' => 'The end date must be after the start date.'];
    $r = $v['rate'] / 100;
    if ($v['method'] === 'compound') {
      $years = floor($n / 365); $rest = $n - $years * 365;
      $base = $v['principal'] * (1 + $r) ** $years;
      $interest = $base * (1 + $r * $rest / 365) - $v['principal'];
      $formula = 'Interest = principal × (1 + rate)^' . vp_str($years) . ' full years × (1 + rate × ' . vp_str($rest) . ' ÷ 365) − principal.';
    } else { $interest = $v['principal'] * $r * $n / 365; $formula = 'Interest = principal × annual rate × days ÷ 365.'; }
    $daily = $v['principal'] * $r / 365;
    $rows = [['Claim amount', 'Your entry', vp_money2($v['principal'])], ['Annual rate', 'Your entry', vp_str($v['rate']) . '%'], ['Days of interest', "{$v['start']} to {$v['end']}", vp_str($n)], ['Method', '', $v['method'] === 'compound' ? 'Compounded annually' : 'Simple'], ['Prejudgment interest', '', vp_money2($interest)], ['Claim plus interest', '', vp_money2($v['principal'] + $interest)]];
    return ['headline' => ['icon' => 'percentage', 'label' => 'Prejudgment interest', 'value' => vp_money2($interest)],
      'tiles' => [['cash', 'Claim plus interest', vp_money2($v['principal'] + $interest), 'Before any post-judgment interest'], ['calendar-event', 'Days', vp_str($n), "{$v['start']} to {$v['end']}"], ['coin', 'Simple interest per day', vp_money2($daily), vp_str($v['rate']) . '% ÷ 365']],
      'notes' => ['Whether prejudgment interest is allowed, the rate, and the start date depend on your state law, contract, or the court. Check them before you rely on this figure.', 'After judgment, a different rate usually applies. In federal court it is set by 28 U.S.C. 1961.'],
      'formula' => $formula, 'table' => ['caption' => 'Prejudgment interest calculation', 'head' => ['Item', 'Detail', 'Value'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
