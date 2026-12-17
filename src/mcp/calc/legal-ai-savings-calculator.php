<?php
// Port of src/scripts/calculators/legal-ai-savings-core.js
return ['id' => 'legal-ai-savings-calculator', 'core' => 'legal-ai-savings', 'name' => 'Legal AI Savings Calculator', 'url' => '/tools/legal-ai-savings-calculator/',
  'summary' => 'yearly hours and value saved by a legal AI tool, net of seat and setup costs',
  'inputs' => ['users' => [0, 100000, 'users', 'integer' => true], 'adoption' => [0, 100, 'share using it %', 'optional' => true], 'hoursSaved' => [0, 168, 'hours saved per user a week'], 'weeks' => [0, 52, 'working weeks a year', 'optional' => true],
    'value' => [0, 1e5, 'value of an hour $'], 'seatCost' => [0, 1e6, 'seat cost per user a month $', 'optional' => true], 'setup' => [0, 1e9, 'one-time setup $', 'optional' => true]],
  'compute' => function (array $v): array {
    if (!vp_pos($v['users']) || !vp_pos($v['hoursSaved']) || !vp_pos($v['value'])) return ['empty' => 'Enter the number of users, hours saved per user each week, and the value of an hour.'];
    $users = floor($v['users']); $weeks = vp_pos($v['weeks']) ? $v['weeks'] : 48;
    $adopt = (vp_pos($v['adoption']) ? min(100, $v['adoption']) : 100) / 100;
    $hours = $users * $adopt * $v['hoursSaved'] * $weeks; $gross = $hours * $v['value'];
    $cost = (vp_pos($v['seatCost']) ? $v['seatCost'] * $users * 12 : 0) + (vp_pos($v['setup']) ? $v['setup'] : 0);
    $net = $gross - $cost; $roi = $cost ? $net / $cost * 100 : null;
    $payback = $cost && $gross > 0 ? $cost / ($gross / 12) : null;
    $rows = [['Hours saved a year', vp_str($users) . ' users × ' . vp_str(vp_round($adopt * 100)) . '% using it × ' . vp_str($v['hoursSaved']) . ' hours × ' . vp_str($weeks) . ' weeks', vp_locale(vp_round($hours))], ['Value of time saved', 'Hours × ' . vp_money0($v['value']), vp_money0($gross)], ['Annual tool cost', vp_money0(vp_pos($v['seatCost']) ? $v['seatCost'] : 0) . ' a seat a month × 12, plus setup', vp_money0($cost)], ['Net annual savings', 'Value − cost', vp_money0($net)]];
    if ($roi !== null) $rows[] = ['Return on cost', 'Net ÷ cost', vp_str(vp_round($roi)) . '%'];
    if ($payback !== null) $rows[] = ['Payback period', 'Cost ÷ monthly value', vp_fixed($payback, 1) . ' months'];
    return ['headline' => ['icon' => 'chart-line', 'label' => 'Net annual savings', 'value' => vp_money0($net)],
      'tiles' => array_merge([['clock-check', 'Hours saved a year', vp_locale(vp_round($hours)), 'Across all users'], ['cash', 'Value of time saved', vp_money0($gross), 'Before tool cost'], ['report-money', 'Annual tool cost', vp_money0($cost), 'Seats and setup']], $payback !== null ? [['calendar-event', 'Payback', vp_fixed($payback, 1) . ' months', 'At this pace']] : []),
      'notes' => ['Saved time only becomes money if it turns into more billed work, lower overtime, or fewer hires. On flat-fee work it raises margin; on hourly work it can lower revenue unless freed hours are rebilled.'],
      'formula' => 'Net savings = (users × adoption × hours saved a week × weeks × value per hour) − (seat cost × users × 12 + setup).',
      'table' => ['caption' => 'How the savings estimate is built', 'head' => ['Item', 'Basis', 'Result'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
