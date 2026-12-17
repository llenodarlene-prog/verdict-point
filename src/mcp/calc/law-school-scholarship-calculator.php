<?php
// Port of src/scripts/calculators/scholarship-core.js
return ['id' => 'law-school-scholarship-calculator', 'core' => 'scholarship', 'name' => 'Law School Scholarship Calculator', 'url' => '/tools/law-school-scholarship-calculator/',
  'summary' => 'net cost of two law school offers, with a lost-scholarship stress test',
  'inputs' => ['years' => [0, 6, 'years of school', 'integer' => true, 'optional' => true], 'tuitionA' => [0, 1e7, 'school A yearly tuition $'], 'scholarA' => [0, 1e7, 'school A yearly scholarship $', 'optional' => true], 'livingA' => [0, 1e7, 'school A yearly living costs $', 'optional' => true], 'condA' => [null, null, 'school A scholarship is conditional', 'type' => 'bool'],
    'tuitionB' => [0, 1e7, 'school B yearly tuition $'], 'scholarB' => [0, 1e7, 'school B yearly scholarship $', 'optional' => true], 'livingB' => [0, 1e7, 'school B yearly living costs $', 'optional' => true], 'condB' => [null, null, 'school B scholarship is conditional', 'type' => 'bool']],
  'compute' => function (array $v): array {
    $net = fn($t, $s, $y, $keep) => $keep ? max(0, $t - $s) * $y : max(0, $t - $s) + $t * ($y - 1);
    $y = vp_pos($v['years']) ? $v['years'] : 3;
    if (!vp_pos($v['tuitionA']) || !vp_pos($v['tuitionB'])) return ['empty' => 'Enter yearly tuition and scholarship for both schools.'];
    $sA = vp_pos($v['scholarA']) ? $v['scholarA'] : 0; $sB = vp_pos($v['scholarB']) ? $v['scholarB'] : 0;
    $a = $net($v['tuitionA'], $sA, $y, true) + (vp_pos($v['livingA']) ? $v['livingA'] * $y : 0); $b = $net($v['tuitionB'], $sB, $y, true) + (vp_pos($v['livingB']) ? $v['livingB'] * $y : 0);
    $aLose = $v['condA'] ? $net($v['tuitionA'], $sA, $y, false) + (vp_pos($v['livingA']) ? $v['livingA'] * $y : 0) : $a; $bLose = $v['condB'] ? $net($v['tuitionB'], $sB, $y, false) + (vp_pos($v['livingB']) ? $v['livingB'] * $y : 0) : $b;
    $cheaper = $a == $b ? 'Both schools' : ($a < $b ? 'School A' : 'School B');
    $rows = [['School A net cost', '(' . vp_money0($v['tuitionA']) . ' − ' . vp_money0($sA) . ') × ' . vp_str($y) . ' years' . ($v['livingA'] ? ' + living costs' : ''), vp_money0($a)], ['School B net cost', '(' . vp_money0($v['tuitionB']) . ' − ' . vp_money0($sB) . ') × ' . vp_str($y) . ' years' . ($v['livingB'] ? ' + living costs' : ''), vp_money0($b)], ['Difference', '', vp_money0(abs($a - $b))]];
    if ($v['condA']) $rows[] = ['School A if the scholarship is lost after year 1', 'Full tuition in later years', vp_money0($aLose)];
    if ($v['condB']) $rows[] = ['School B if the scholarship is lost after year 1', 'Full tuition in later years', vp_money0($bLose)];
    return ['headline' => ['icon' => 'scale', 'label' => "$cheaper costs less", 'value' => vp_money0(abs($a - $b))], 'tiles' => [['receipt-2', 'School A', vp_money0($a), 'Net cost'], ['receipt-2', 'School B', vp_money0($b), 'Net cost']],
      'notes' => ['Ask each school whether the scholarship has conditions, such as a minimum GPA or class rank, and how many students kept it last year. Each ABA-approved law school publishes conditional scholarship data in its Standard 509 disclosure.'], 'formula' => 'Net cost = (tuition − scholarship) × years + living costs. The stress test charges full tuition after year 1.',
      'table' => ['caption' => 'Scholarship comparison', 'head' => ['Item', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
