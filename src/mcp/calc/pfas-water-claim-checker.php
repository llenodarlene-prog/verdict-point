<?php
// Port of src/scripts/calculators/pfas-core.js
return ['id' => 'pfas-water-claim-checker', 'core' => 'pfas', 'name' => 'PFAS Water Claim Checker', 'url' => '/tools/pfas-water-claim-checker/',
  'summary' => 'compares PFAS water results in ppt with EPA limits and lists related sources; no payout estimate',
  'inputs' => ['pfoa' => [0, 1e6, 'PFOA ppt', 'optional' => true], 'pfos' => [0, 1e6, 'PFOS ppt', 'optional' => true], 'pfhxs' => [0, 1e6, 'PFHxS ppt', 'optional' => true], 'pfna' => [0, 1e6, 'PFNA ppt', 'optional' => true], 'genx' => [0, 1e6, 'HFPO-DA (GenX) ppt', 'optional' => true], 'afff' => [null, null, 'exposed to firefighting foam (AFFF)', 'type' => 'bool']],
  'compute' => function (array $v): array {
    $MCL = ['pfoa' => ['PFOA', 4.0], 'pfos' => ['PFOS', 4.0], 'pfhxs' => ['PFHxS', 10], 'pfna' => ['PFNA', 10], 'genx' => ['HFPO-DA (GenX)', 10]];
    $ATSDR = [['Increases in cholesterol levels', 'PFOA, PFOS, PFNA, PFDA'], ['Lower antibody response to some vaccines', 'PFOA, PFOS, PFHxS, PFDA'], ['Changes in liver enzymes', 'PFOA, PFOS, PFHxS'], ['Pregnancy-induced hypertension and preeclampsia', 'PFOA, PFOS'], ['Small decreases in birth weight', 'PFOA, PFOS'], ['Kidney and testicular cancer', 'PFOA']];
    $entered = array_filter($MCL, fn($k) => vp_num($v[$k]) && $v[$k] >= 0, ARRAY_FILTER_USE_KEY);
    if (!$entered && !$v['afff']) return ['empty' => 'Enter PFAS results from your water report (in parts per trillion), or tick the firefighting foam box.'];
    $rows = [];
    foreach ($entered as $k => [$name, $mcl]) $rows[] = [$name, 'EPA MCL ' . vp_str($mcl) . ' ppt', $v[$k] > $mcl ? vp_str($v[$k]) . ' ppt, above the limit (' . vp_fixed($v[$k] / $mcl, 1) . '×)' : vp_str($v[$k]) . ' ppt, at or below the limit'];
    $over = [];
    foreach ($entered as $k => [$name, $mcl]) if ($v[$k] > $mcl) $over[] = $name;
    $notes = ['EPA set these limits in April 2024. Systems have until 2027 for initial monitoring and until 2029 to fix exceedances. On May 18, 2026, EPA proposed keeping the PFOA and PFOS limits with an option to extend compliance to 2031, and rescinding the PFHxS, PFNA, GenX, and Hazard Index limits.', 'Compliance is based on running annual averages at the sampling point, so a single high result is not by itself a violation.'];
    if ($v['afff']) $notes[] = 'Federal AFFF (firefighting foam) lawsuits are consolidated in MDL No. 2873 in the District of South Carolina, before Judge Richard M. Gergel. Claims there include personal injury, medical monitoring, and property damage. Talk to a lawyer about eligibility and any deadlines.';
    $notes[] = 'ATSDR lists associations, not proof that PFAS caused a person\'s illness. Talk to a doctor about health concerns.';
    foreach ($ATSDR as [$e, $s]) $rows[] = [$e, 'ATSDR-listed association', $s];
    return ['headline' => ['icon' => 'search', 'label' => 'Results above EPA limits', 'value' => $entered ? ($over ? implode(', ', $over) : 'None') : 'No results entered'],
      'tiles' => array_merge([['list-details', 'Results checked', (string) count($entered), 'Against 2024 EPA MCLs'], ['scale', 'Above the limit', (string) count($over), implode(', ', $over) ?: 'None']], $v['afff'] ? [['file-description', 'AFFF lawsuits', 'MDL No. 2873', 'D.S.C.']] : []),
      'notes' => $notes, 'formula' => 'Each result is compared with EPA\'s maximum contaminant level for that PFAS, in parts per trillion. No payout estimate is given.',
      'table' => ['caption' => 'Your PFAS results and related sources', 'head' => ['Item', 'Basis', 'Result'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
