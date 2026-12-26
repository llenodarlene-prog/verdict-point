<?php
// Port of src/scripts/calculators/legal-deadline-core.js, as tests/support/mcp-adapters.mjs (legalDeadline) calls it
return ['id' => 'legal-deadline-calculator', 'core' => 'adapter:legalDeadline', 'name' => 'Legal Deadline Calculator', 'url' => '/tools/legal-deadline-calculator/',
  'summary' => 'a deadline counted in calendar or business days from a start date, skipping weekends and federal holidays and rolling a last day that falls on one',
  'inputs' => ['start' => [null, null, 'start (trigger) date, 1990 to 2100', 'type' => 'date'], 'days' => [0, 1000, 'number of days', 'integer' => true],
    'direction' => [null, null, 'count forward or backward', 'choices' => ['forward', 'backward'], 'optional' => true], 'mode' => [null, null, 'calendar or business days', 'choices' => ['calendar', 'business'], 'optional' => true],
    'includeStart' => [null, null, 'count the start date as day 1', 'type' => 'bool'], 'adjust' => [null, null, 'roll a last day on a weekend or holiday', 'choices' => ['roll', 'none'], 'optional' => true],
    'holidays' => [null, null, 'skip federal holidays (default true)', 'type' => 'bool', 'default' => true]],
  'compute' => function (array $v): array {
    $start = vp_dl_parse($v['start']);
    if ($start === null || !vp_num($v['days']) || floor((float) $v['days']) != $v['days']) return ['empty' => 'Enter a start date (YYYY-MM-DD, 1990 to 2100) and a whole number of days.'];
    $r = vp_dl_calculate($start, (int) $v['days'], $v['direction'] === 'backward' ? 'backward' : 'forward', $v['mode'] === 'business' ? 'business' : 'calendar', $v['includeStart'] === true, $v['adjust'] === 'none' ? 'none' : 'roll', $v['holidays'] !== false);
    $skipped = [];
    foreach ($r['steps'] as $s) if ($s['kind'] === 'skip' || $s['kind'] === 'roll') $skipped[] = ['date' => vp_dl_iso($s['date']), 'reason' => $s['note']];
    return ['deadline' => vp_dl_iso($r['deadline']), 'deadlineText' => vp_dl_long($r['deadline']), 'lastCounted' => vp_dl_iso($r['lastCounted']), 'rolled' => $r['rolled'], 'rolledDays' => $r['rolledDays'],
      'landsOnExcluded' => $r['landsOnExcluded'], 'calendarSpan' => $r['calendarSpan'], 'skipped' => $skipped];
  }];
