<?php
// Port of src/scripts/calculators/ube-score-core.js
$UBE_MIN = [260 => ['Alabama', 'Iowa', 'Minnesota', 'Missouri', 'New Mexico', 'North Dakota', 'Oklahoma', 'Utah'], 264 => ['Indiana'], 266 => ['Connecticut', 'District of Columbia', 'Idaho', 'Illinois', 'Kansas', 'Kentucky', 'Maryland', 'Montana', 'New Jersey', 'New York', 'South Carolina', 'Washington', 'Virgin Islands'], 268 => ['Michigan'], 270 => ['Alaska', 'Arizona', 'Arkansas', 'Colorado', 'Maine', 'Massachusetts', 'Nebraska', 'New Hampshire', 'North Carolina', 'Ohio', 'Oregon', 'Pennsylvania', 'Rhode Island', 'Tennessee', 'Texas', 'Vermont', 'West Virginia', 'Wyoming']];
$UBE_AGE = ['2 years' => ['North Dakota', 'Rhode Island'], '2 years/5 years' => ['Iowa'], '25 months' => ['Alabama'], '30 months' => ['Pennsylvania'], '3 years' => ['Arkansas', 'Maine', 'Maryland', 'Massachusetts', 'Michigan', 'Minnesota', 'Montana', 'Nebraska', 'New Jersey', 'New Mexico', 'New York', 'North Carolina', 'Oklahoma', 'Oregon', 'South Carolina', 'Virgin Islands', 'West Virginia'], '3 years/5 years' => ['Colorado', 'New Hampshire', 'Tennessee', 'Utah', 'Vermont', 'Wyoming'], '37 months' => ['Idaho'], '40 months' => ['Washington'], '4 years' => ['Illinois'], '5 years' => ['Alaska', 'Arizona', 'Connecticut', 'District of Columbia', 'Indiana', 'Kansas', 'Kentucky', 'Missouri', 'Ohio', 'Texas']];
$MINIMUM = []; foreach ($UBE_MIN as $s => $js) foreach ($js as $j) $MINIMUM[$j] = $s;
$MAX_AGE = []; foreach ($UBE_AGE as $a => $js) foreach ($js as $j) $MAX_AGE[$j] = $a;
$JURIS = array_keys($MINIMUM); sort($JURIS, SORT_STRING);
return ['id' => 'ube-score-calculator', 'core' => 'ube-score', 'name' => 'UBE Score Calculator', 'url' => '/tools/ube-score-calculator/',
  'summary' => 'estimated legacy UBE total from scaled MBE, MEE and MPT scores, with jurisdiction minimums',
  'inputs' => ['mbe' => [0, 200, 'scaled MBE'], 'mee' => [0, 200, 'scaled MEE (MBE scale)'], 'mpt' => [0, 200, 'scaled MPT (MBE scale)'], 'jurisdiction' => [null, null, 'jurisdiction', 'optional' => true, 'choices' => $JURIS]],
  'compute' => function (array $v) use ($MINIMUM, $MAX_AGE, $JURIS): array {
    $ok = fn($x) => vp_num($x) && $x > 0 && $x <= 200;
    if (!$ok($v['mbe']) || !$ok($v['mee']) || !$ok($v['mpt'])) return ['empty' => 'Enter your scaled MBE, MEE, and MPT scores (each on the 200-point MBE scale) to estimate your UBE total.'];
    $total = vp_round(2 * (0.5 * $v['mbe'] + 0.3 * $v['mee'] + 0.2 * $v['mpt']) * 10) / 10;
    $passing = array_values(array_filter($JURIS, fn($j) => $total >= $MINIMUM[$j]));
    $j = $v['jurisdiction'] && isset($MINIMUM[$v['jurisdiction']]) ? $v['jurisdiction'] : null;
    $rows = [['MBE (50%)', 'Scaled score', vp_str($v['mbe'])], ['MEE (30%)', 'Scaled to the MBE', vp_str($v['mee'])], ['MPT (20%)', 'Scaled to the MBE', vp_str($v['mpt'])], ['Estimated UBE total', '2 × weighted average', vp_fixed($total, 1)], ['Jurisdictions where this meets the minimum', 'Of ' . count($JURIS) . ' listed', (string) count($passing)]];
    if ($j) array_push($rows, ["$j minimum", 'NCBE minimum score table', (string) $MINIMUM[$j]], ["$j transfer limit", 'Maximum age of a transferred score', $MAX_AGE[$j] ?? 'Not listed']);
    return ['headline' => ['icon' => 'chart-bar', 'label' => 'Estimated UBE total score', 'value' => vp_fixed($total, 1)],
      'tiles' => array_merge([['list-details', 'Meets the minimum in', count($passing) . ' jurisdictions', 'Legacy UBE']], $j ? [['scale', $j, $total >= $MINIMUM[$j] ? 'Meets the minimum' : vp_fixed($MINIMUM[$j] - $total, 1) . ' points short', 'Minimum ' . $MINIMUM[$j]]] : []),
      'notes' => ['NCBE computes official totals. This estimate uses its published weights and may differ slightly because of rounding.', 'Between July 2026 and July 2028, most jurisdictions move to the NextGen UBE, scored on a 500 to 750 scale. This calculator covers the legacy UBE only.', 'Rules change. Confirm the minimum and transfer limit with the jurisdiction\'s bar admission agency.'],
      'formula' => 'UBE total ≈ 2 × (0.5 × MBE + 0.3 × MEE + 0.2 × MPT), with each part on the MBE scale.',
      'table' => ['caption' => 'Your estimated UBE score', 'head' => ['Part', 'Basis', 'Score'], 'rows' => $rows], 'summary' => array_merge(vp_summary($rows), ['Meets the minimum in: ' . (implode(', ', $passing) ?: 'none listed')])];
  }];
