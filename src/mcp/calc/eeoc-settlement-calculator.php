<?php
// Port of src/scripts/calculators/eeoc-core.js (damages scenario from _settlement.php, dates from _deadline.php)
return ['id' => 'eeoc-settlement-calculator', 'core' => 'eeoc', 'name' => 'EEOC Settlement Calculator', 'url' => '/tools/eeoc-settlement-calculator/',
  'summary' => 'EEOC charge filing deadline (180 or 300 days) and an illustrative back pay, front pay and capped damages scenario',
  'inputs' => ['incident' => [null, null, 'date of the discrimination, 1990 to 2100', 'type' => 'date', 'optional' => true], 'agency' => [null, null, 'state or local agency coverage', 'choices' => ['none', 'state', 'local'], 'optional' => true],
    'annualPay' => [0, 1e8, 'annual pay $', 'optional' => true], 'annualBenefits' => [0, 1e8, 'annual benefits $', 'optional' => true], 'monthsOut' => [0, 600, 'months since the job ended', 'optional' => true], 'interimEarnings' => [0, 1e8, 'earnings from other work since $', 'optional' => true],
    'frontMonths' => [0, 600, 'front pay months', 'optional' => true], 'futureEarnings' => [0, 1e7, 'expected monthly earnings during front pay $', 'optional' => true], 'claim' => [null, null, 'claim type', 'choices' => ['title-vii', 'adea-epa', 'other']],
    'employerSize' => [null, null, 'employer size', 'choices' => ['15-100', '101-200', '201-500', '501+']], 'otherDamages' => [0, 1e9, 'compensatory and punitive damages to test $', 'optional' => true], 'feePct' => [0, 100, 'attorney fee %', 'optional' => true], 'willful' => [null, null, 'intentional (willful) violation', 'type' => 'bool']],
  'compute' => function (array $v): array {
    $agencies = ['none' => 'No state or local agency', 'state' => 'State agency enforces a similar law', 'local' => 'Only a local agency'];
    $base = vp_wrongful_termination($v);
    $d = null;
    if ($v['incident']) {
      $start = vp_dl_parse($v['incident']);
      if ($start === null) return ['empty' => 'Enter the date of the discrimination as YYYY-MM-DD, or leave it blank.'];
      $agency = $v['agency'] ?? '';
      $days = $v['claim'] === 'adea-epa' ? ($agency === 'state' ? 300 : 180) : ($agency === 'state' || $agency === 'local' ? 300 : 180);
      $r = vp_dl_calculate($start, $days);
      $d = ['days' => $days, 'rolled' => $r['rolled'], 'text' => vp_dl_long($r['deadline']), 'start' => $start];
    }
    if (isset($base['empty']) && !$d) return ['empty' => 'Enter the date of the discrimination to see the charge deadline, or your pay and months out to see a damages scenario.'];
    $row = $d ? ['EEOC charge filing deadline', "{$d['days']} calendar days from " . vp_dl_long($d['start']) . ($d['rolled'] ? ', moved to the next business day' : ''), $d['text']] : null;
    $notes = [];
    if ($d) $notes[] = $v['claim'] === 'adea-epa' ? 'Equal Pay Act claims do not need an EEOC charge: you can sue within two years of the last discriminatory paycheck, or three years if willful. Age claims use the charge deadline shown.' : 'After you receive a Notice of Right to Sue, the EEOC says you must file your lawsuit within 90 days. Federal employees use a different process and generally must contact an agency EEO counselor within 45 days.';
    if (isset($base['empty'])) {
      return ['headline' => ['icon' => 'calendar-event', 'label' => 'EEOC charge filing deadline', 'value' => $d['text']],
        'tiles' => [['calendar-event', 'Days allowed', (string) $d['days'], $agencies[$v['agency'] ?? ''] ?? $agencies['none']]],
        'notes' => $notes, 'formula' => 'EEOC: 180 calendar days from the discrimination, or 300 days where a state or local agency enforces a similar law (for age, only a state law and agency). Weekends and holidays count, but a deadline on one moves to the next business day.',
        'table' => ['caption' => 'Deadline', 'head' => ['Item', 'Basis', 'Date'], 'rows' => [$row]], 'summary' => array_merge(["{$row[0]}: {$row[2]}"], $notes)];
    }
    if ($d) { array_unshift($base['tiles'], ['calendar-event', 'Charge deadline', $d['text'], "{$d['days']} days"]); array_unshift($base['table']['rows'], $row); array_unshift($base['summary'], "{$row[0]}: {$d['text']}"); }
    $base['notes'] = array_merge($notes, $base['notes'] ?? []);
    return $base;
  }];
