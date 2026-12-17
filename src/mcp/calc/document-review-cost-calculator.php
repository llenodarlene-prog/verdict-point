<?php
// Port of src/scripts/calculators/doc-review-core.js
return ['id' => 'document-review-cost-calculator', 'core' => 'doc-review', 'name' => 'Document Review Cost Calculator', 'url' => '/tools/document-review-cost-calculator/',
  'summary' => 'document review cost, hours and working days after culling and quality control',
  'inputs' => ['docs' => [0, 1e9, 'documents'], 'cull' => [0, 100, 'culled %', 'optional' => true], 'speed' => [0, 1e6, 'documents reviewed per hour'], 'rate' => [0, 1e6, 'hourly rate $'],
    'qcPct' => [0, 100, 'quality-control share %', 'optional' => true], 'qcRate' => [0, 1e6, 'quality-control rate $', 'optional' => true], 'reviewers' => [0, 500, 'reviewers', 'integer' => true, 'optional' => true], 'hoursPerDay' => [0, 24, 'hours a day', 'optional' => true]],
  'compute' => function (array $v): array {
    $num = fn($n) => vp_locale(vp_round($n));
    if (!vp_pos($v['docs']) || !vp_pos($v['speed']) || !vp_pos($v['rate'])) return ['empty' => 'Enter the number of documents, documents reviewed per hour, and the hourly rate.'];
    $cull = (vp_pos($v['cull']) ? min(100, $v['cull']) : 0) / 100; $qc = (vp_pos($v['qcPct']) ? min(100, $v['qcPct']) : 0) / 100;
    $left = $v['docs'] * (1 - $cull); $hours = $left / $v['speed']; $firstCost = $hours * $v['rate'];
    $qcHours = $hours * $qc; $qcRate = vp_pos($v['qcRate']) ? $v['qcRate'] : $v['rate']; $qcCost = $qcHours * $qcRate;
    $reviewers = vp_pos($v['reviewers']) ? floor($v['reviewers']) : 1; $hpd = vp_pos($v['hoursPerDay']) ? $v['hoursPerDay'] : 8;
    $days = ($hours + $qcHours) / ($reviewers * $hpd); $total = $firstCost + $qcCost;
    $rows = [['Documents after culling', $num($v['docs']) . ' less ' . vp_str(vp_round($cull * 100)) . '%', $num($left)], ['First-pass review hours', $num($left) . ' ÷ ' . vp_str($v['speed']) . ' per hour', vp_fixed($hours, 1)], ['First-pass cost', 'Hours × ' . vp_money0($v['rate']), vp_money0($firstCost)], ['Quality-control hours', vp_str(vp_round($qc * 100)) . '% of first-pass hours', vp_fixed($qcHours, 1)], ['Quality-control cost', 'Hours × ' . vp_money0($qcRate), vp_money0($qcCost)], ['Total review cost', 'First pass + quality control', vp_money0($total)], ['Working days', vp_str($reviewers) . ' reviewer(s) × ' . vp_str($hpd) . ' hours a day', vp_fixed($days, 1)]];
    return ['headline' => ['icon' => 'report-money', 'label' => 'Estimated review cost', 'value' => vp_money0($total)],
      'tiles' => [['search', 'Documents to review', $num($left), 'After culling'], ['clock-hour-4', 'Review hours', vp_fixed($hours + $qcHours, 1), 'Including quality control'], ['calendar-event', 'Working days', vp_fixed($days, 1), vp_str($reviewers) . ' reviewer(s)'], ['coin', 'Cost per document', vp_money0($left ? $total / $left : ($total ? INF : NAN)), 'After culling']],
      'notes' => ['Review speed varies with document type, language, and how complex the issues are. Run a sample batch to measure your real pace.'],
      'formula' => 'Cost = (documents after culling ÷ docs per hour) × rate, plus quality-control hours × QC rate.',
      'table' => ['caption' => 'How the estimate is built', 'head' => ['Item', 'Basis', 'Result'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
