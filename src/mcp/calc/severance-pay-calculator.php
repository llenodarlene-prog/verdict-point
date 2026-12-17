<?php
// Port of src/scripts/calculators/severance-core.js
return ['id' => 'severance-pay-calculator', 'core' => 'severance', 'name' => 'Severance Pay Calculator', 'url' => '/tools/severance-pay-calculator/',
  'summary' => 'severance from a weeks-per-year formula, with optional minimum, cap and PTO payout',
  'inputs' => ['salary' => [0, 1e8, 'annual base pay $'], 'years' => [0, 80, 'years of service'], 'weeks' => [0, 52, 'weeks of pay per year of service'], 'minWeeks' => [0, 520, 'minimum weeks', 'optional' => true],
    'maxWeeks' => [0, 520, 'maximum weeks', 'optional' => true], 'pto' => [0, 1e4, 'unused PTO hours', 'optional' => true]],
  'compute' => function (array $v): array {
    if (!vp_pos($v['salary']) || !vp_pos($v['years']) || !vp_pos($v['weeks'])) return ['empty' => 'Enter your annual base pay, years of service, and weeks of pay per year from your offer or policy.'];
    $weekly = $v['salary'] / 52;
    $weeks = $v['years'] * $v['weeks'];
    $raw = $weeks;
    if (vp_pos($v['minWeeks'])) $weeks = max($weeks, $v['minWeeks']);
    if (vp_pos($v['maxWeeks'])) $weeks = min($weeks, $v['maxWeeks']);
    $ptoH = $v['pto'] ?: 0;
    $sev = $weeks * $weekly; $pto = $ptoH * $v['salary'] / 2080; $total = $sev + $pto;
    $rows = [['Weekly base pay', vp_money0($v['salary']) . ' ÷ 52', vp_money0($weekly)], ['Formula weeks', vp_str($v['years']) . ' years × ' . vp_str($v['weeks']) . ' weeks', vp_str(vp_round($raw * 100) / 100)]];
    if ($weeks != $raw) $rows[] = ['Weeks after minimum or cap', 'Your policy', vp_str(vp_round($weeks * 100) / 100)];
    $rows[] = ['Severance pay', '', vp_money0($sev)];
    if ($pto) $rows[] = ['Unused PTO payout', vp_str($v['pto']) . ' h × ' . vp_money0($v['salary'] / 2080), vp_money0($pto)];
    $rows[] = ['Estimated total', '', vp_money0($total)];
    return ['headline' => ['icon' => 'moneybag', 'label' => 'Estimated severance package', 'value' => vp_money0($total)],
      'tiles' => array_merge([['calendar-event', 'Weeks of pay', vp_str(vp_round($weeks * 100) / 100), vp_str($v['weeks']) . ' per year of service'], ['cash', 'Severance pay', vp_money0($sev), 'Before taxes']], $pto ? [['clock-check', 'PTO payout', vp_money0($pto), vp_str($v['pto']) . ' hours']] : []),
      'notes' => ['Federal law does not require severance. The amount comes from your offer, contract, or company policy.', 'Severance is usually taxable as wages. Read any release of claims before you sign it.'],
      'formula' => 'Severance = weekly base pay × (years of service × weeks per year), adjusted to any minimum or maximum.',
      'table' => ['caption' => 'Severance estimate', 'head' => ['Item', 'Calculation', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
