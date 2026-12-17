<?php
// Port of src/scripts/calculators/ediscovery-cost-core.js
return ['id' => 'ediscovery-cost-calculator', 'core' => 'ediscovery-cost', 'name' => 'eDiscovery Cost Calculator', 'url' => '/tools/ediscovery-cost-calculator/',
  'summary' => 'compares per-GB, per-user and per-case-tier eDiscovery hosting costs over a matter',
  'inputs' => ['gb' => [0, 1e7, 'data at the start GB'], 'months' => [1, 120, 'months hosted', 'integer' => true], 'reviewers' => [0, 100000, 'reviewers', 'integer' => true], 'cull' => [0, 100, 'data removed after month 1 %', 'optional' => true],
    'gbRate' => [0, 1e5, 'hosting per GB per month $', 'optional' => true], 'gbProcessing' => [0, 1e5, 'one-time processing per GB $', 'optional' => true], 'userRate' => [0, 1e6, 'price per user per month $', 'optional' => true], 'tierRate' => [0, 1e8, 'tier price per month $', 'optional' => true]],
  'compute' => function (array $v): array {
    $hosted = fn($gb, $cull, $month) => $month === 1 ? $gb : $gb * (1 - $cull / 100);
    if ($v['gb'] === null || $v['months'] === null || $v['reviewers'] === null) return ['empty' => 'Enter your data size, months hosted, and reviewers, then at least one pricing model.'];
    $cull = $v['cull'] ?: 0; $res = [];
    if ($v['gbRate'] !== null) { $h = 0; for ($m = 1; $m <= $v['months']; $m++) $h += $hosted($v['gb'], $cull, $m) * $v['gbRate']; $res['gb'] = ['label' => 'Per GB', 'total' => $h + $v['gb'] * ($v['gbProcessing'] ?: 0)]; }
    if ($v['userRate'] !== null) $res['user'] = ['label' => 'Per user', 'total' => $v['userRate'] * $v['reviewers'] * $v['months']];
    if ($v['tierRate'] !== null) $res['tier'] = ['label' => 'Per-case tier', 'total' => $v['tierRate'] * $v['months']];
    foreach ($res as &$r) { $r['monthly'] = $r['total'] / $v['months']; $r['perGb'] = $v['gb'] > 0 ? $r['total'] / $v['gb'] : null; } unset($r);
    $keys = array_keys($res);
    if (!$keys) return ['empty' => 'Enter the rate for at least one pricing model.'];
    $sorted = $keys; usort($sorted, fn($a, $b) => $res[$a]['total'] <=> $res[$b]['total']);
    $best = $res[$sorted[0]]; $worst = $res[$sorted[count($sorted) - 1]];
    $after = $hosted($v['gb'], $cull, 2);
    return [
      'headline' => ['icon' => 'search', 'label' => 'Lowest total over ' . vp_str($v['months']) . ' months', 'value' => "{$best['label']}: " . vp_money0($best['total'])],
      'tiles' => [['calendar-check', 'Average per month', vp_money0($best['monthly']), $best['label']], ['file-description', 'Cost per GB', $best['perGb'] === null ? 'Not available' : vp_money2($best['perGb']), 'Total cost ÷ starting data'], ['chart-bar', 'Data hosted after culling', vp_numfmt($after) . ' GB', 'From month 2 in the per-GB model'], ['scale', 'Gap to the highest model', count($keys) > 1 ? vp_money0($worst['total'] - $best['total']) : 'Add another model', count($keys) > 1 ? "{$worst['label']} costs more" : '']],
      'table' => ['caption' => 'Pricing model comparison', 'head' => ['Model', 'Per month', 'Total', 'Per GB'], 'rows' => array_map(fn($k) => [$res[$k]['label'], vp_money0($res[$k]['monthly']), vp_money0($res[$k]['total']), $res[$k]['perGb'] === null ? 'n/a' : vp_money2($res[$k]['perGb'])], $keys)],
      'formula' => 'Per GB = data hosted each month × hosting rate, plus starting data × processing rate. Culling lowers hosted data from month 2. Per user = price × reviewers × months. Per-case tier = tier price × months.',
      'summary' => array_map(fn($k) => "{$res[$k]['label']}: " . vp_money0($res[$k]['total']) . ' over ' . vp_str($v['months']) . ' months', $keys),
      'results' => $res,
    ];
  }];
