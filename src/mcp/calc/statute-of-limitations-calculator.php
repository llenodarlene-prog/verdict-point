<?php
// Port of src/scripts/calculators/statute-of-limitations-core.js
$SOL_CLAIMS = [
  'negligence' => ['years' => 2, 'label' => 'Negligence', 'cite' => 's. 95.11(5)(a)'],
  'medmal' => ['years' => 2, 'label' => 'Medical malpractice', 'cite' => 's. 95.11(5)(c)', 'note' => 'Runs from the incident or from when it was or should have been discovered. No suit may be filed more than 4 years after the incident (7 years if fraud or concealment prevented discovery), with an exception for minors.'],
  'wrongfulDeath' => ['years' => 2, 'label' => 'Wrongful death', 'cite' => 's. 95.11(5)(e)'],
  'profmal' => ['years' => 2, 'label' => 'Professional malpractice (not medical)', 'cite' => 's. 95.11(5)(b)', 'note' => 'Runs from when the cause of action is discovered or should have been discovered.'],
  'wages' => ['years' => 2, 'label' => 'Unpaid wages or overtime', 'cite' => 's. 95.11(5)(d)'],
  'defamation' => ['years' => 2, 'label' => 'Libel or slander', 'cite' => 's. 95.11(5)(h)'],
  'intentional' => ['years' => 4, 'label' => 'Assault, battery, false arrest, or malicious prosecution', 'cite' => 's. 95.11(3)(n)', 'note' => 'Some abuse-related intentional torts have different periods under other subsections of s. 95.11.'],
  'products' => ['years' => 4, 'label' => 'Injury from a defective product', 'cite' => 's. 95.11(3)(d)', 'note' => 'Section 95.031(2)(b) adds a discovery rule and a repose period for products liability.'],
  'property' => ['years' => 4, 'label' => 'Damage to personal property', 'cite' => 's. 95.11(3)(g)'],
  'fraud' => ['years' => 4, 'label' => 'Fraud', 'cite' => 's. 95.11(3)(i)', 'note' => 'Under s. 95.031(2)(a) the period runs from discovery, but no action may begin more than 12 years after the fraud.'],
  'oral' => ['years' => 4, 'label' => 'Oral (unwritten) contract', 'cite' => 's. 95.11(3)(j)'],
  'written' => ['years' => 5, 'label' => 'Written contract', 'cite' => 's. 95.11(2)(b)'],
  'judgment' => ['years' => 20, 'label' => 'Action on a Florida court judgment', 'cite' => 's. 95.11(1)'],
];
return ['id' => 'statute-of-limitations-calculator', 'core' => 'statute-of-limitations', 'name' => 'Statute of Limitations Calculator', 'url' => '/tools/statute-of-limitations-calculator/',
  'summary' => 'Florida filing deadline for common claims from the date the claim arose, with days remaining',
  'inputs' => ['claim' => [null, null, 'claim type', 'choices' => array_keys($SOL_CLAIMS)], 'accrual' => [null, null, 'date the claim arose', 'type' => 'date'], 'today' => [null, null, 'date to count from (default: today, UTC)', 'type' => 'date', 'optional' => true]],
  'compute' => function (array $v) use ($SOL_CLAIMS): array {
    $parse = fn($iso) => is_string($iso) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $iso, $m) ? [(int) $m[1], (int) $m[2], (int) $m[3]] : null;
    $fmt = fn($y, $m, $d) => vp_long_date((float) gmmktime(0, 0, 0, $m, $d, $y) * 1000);
    $c = $SOL_CLAIMS[$v['claim']] ?? null; $p = $parse($v['accrual']);
    if (!$c || !$p) return ['empty' => 'Choose a claim type and enter the date the claim arose to see the Florida deadline.'];
    [$y, $m, $d] = $p; $y += $c['years'];
    if ($m === 2 && $d === 29 && !(($y % 4 === 0 && $y % 100 !== 0) || $y % 400 === 0)) $d = 28;
    $deadline = $fmt($y, $m, $d);
    $today = $parse($v['today']) ?? array_map('intval', explode('-', gmdate('Y-n-j')));
    $days = vp_round((gmmktime(0, 0, 0, $m, $d, $y) - gmmktime(0, 0, 0, $today[1], $today[2], $today[0])) / 86400);
    $status = $days < 0 ? 'Passed ' . vp_str(-$days) . ' days ago' : ($days == 0 ? 'Today' : vp_str($days) . ' days left');
    $rows = [['Claim type', $c['cite'], $c['label']], ['Date the claim arose', 'Accrual under s. 95.031(1)', $fmt(...$p)], ['Limitation period', $c['cite'], "{$c['years']} years"], ['Deadline to file', 'Same date, ' . $c['years'] . ' years later', $deadline], ['Time remaining', 'From today', $status]];
    return ['headline' => ['icon' => 'calendar-due', 'label' => 'Last day to file (estimate)', 'value' => $deadline],
      'tiles' => [['hourglass', 'Limitation period', "{$c['years']} years", $c['cite']], ['calendar-event', 'Status', $status, $days < 0 ? 'The period may have run' : 'Before tolling or exceptions']],
      'notes' => array_values(array_filter([$c['note'] ?? null, 'Tolling, discovery rules, notice requirements, and claims against the government can change the deadline. Talk to a Florida lawyer before relying on this date.'])),
      'formula' => "Deadline = the date the claim arose + {$c['years']} years ({$c['cite']}). No tolling applied.",
      'table' => ['caption' => 'How the deadline is found', 'head' => ['Item', 'Basis', 'Result'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
