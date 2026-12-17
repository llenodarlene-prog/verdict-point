<?php
// Port of src/scripts/calculators/lawyer-salary-core.js
return ['id' => 'lawyer-salary-comparison', 'core' => 'lawyer-salary', 'name' => 'Lawyer Salary Comparison', 'url' => '/tools/lawyer-salary-comparison/',
  'summary' => 'compares a salary with BLS May 2025 pay for lawyers or paralegals, nationally and by industry',
  'inputs' => ['role' => [null, null, 'role', 'choices' => ['lawyer', 'paralegal']], 'salary' => [0, 1e8, 'annual salary $'],
    'industry' => [null, null, 'industry', 'optional' => true, 'choices' => ['Federal government', 'Federal government, excluding postal service', 'Finance and insurance', 'Legal services', 'Local government, excluding education and hospitals', 'State government, excluding education and hospitals']]],
  'compute' => function (array $v): array {
    $DATA = [
      'lawyer' => ['label' => 'Lawyers', 'p10' => 78360, 'median' => 159670, 'p90' => 351600, 'jobs' => 863700, 'industries' => [['Federal government', 178380], ['Legal services', 157870], ['Local government, excluding education and hospitals', 131390], ['State government, excluding education and hospitals', 115330]]],
      'paralegal' => ['label' => 'Paralegals and legal assistants', 'p10' => 44740, 'median' => 62890, 'p90' => 101500, 'jobs' => 404900, 'industries' => [['Federal government, excluding postal service', 81470], ['Finance and insurance', 80120], ['Local government, excluding education and hospitals', 63370], ['Legal services', 61770], ['State government, excluding education and hospitals', 59320]]],
    ];
    $ALL_MEDIAN = 50980;
    $pct = fn($a, $b) => ($a >= $b ? '+' : '−') . vp_fixed(abs(($a - $b) / $b * 100), 1) . '%';
    $d = $DATA[$v['role']] ?? $DATA['lawyer'];
    if (!vp_pos($v['salary'])) return ['empty' => 'Enter your annual salary to compare it with the national figures.'];
    $s = $v['salary'];
    $band = $s < $d['p10'] ? 'Below the 10th percentile' : ($s > $d['p90'] ? 'Above the 90th percentile' : ($s >= $d['median'] ? 'Between the median and the 90th percentile' : 'Between the 10th percentile and the median'));
    $ind = null;
    foreach ($d['industries'] as $i) if ($i[0] === $v['industry']) { $ind = $i; break; }
    $rows = [['Your salary', 'Your entry', vp_money0($s)], ["{$d['label']}: 10th percentile", 'BLS, May 2025', vp_money0($d['p10'])], ["{$d['label']}: median", 'BLS, May 2025', vp_money0($d['median'])], ["{$d['label']}: 90th percentile", 'BLS, May 2025', vp_money0($d['p90'])], ['Your salary vs the median', 'Difference', $pct($s, $d['median'])]];
    if ($ind) array_push($rows, ["Median in {$ind[0]}", 'BLS, May 2025', vp_money0($ind[1])], ['Your salary vs that industry median', 'Difference', $pct($s, $ind[1])]);
    $rows[] = ['All U.S. occupations: median', 'BLS, May 2025', vp_money0($ALL_MEDIAN)];
    return ['headline' => ['icon' => 'chart-bar', 'label' => 'Your salary vs the ' . strtolower($d['label']) . ' median', 'value' => $pct($s, $d['median'])],
      'tiles' => array_merge([['scale', 'Where you fall', $band, 'National pay range'], ['cash', 'National median', vp_money0($d['median']), $d['label']]], $ind ? [['briefcase', 'Industry median', vp_money0($ind[1]), $ind[0]]] : []),
      'notes' => ['These are national figures. Pay varies widely by state, city, firm size, and experience, which this comparison does not adjust for.'],
      'formula' => 'Difference = (your salary − benchmark) ÷ benchmark.',
      'table' => ['caption' => 'How your salary compares', 'head' => ['Benchmark', 'Source', 'Value'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
