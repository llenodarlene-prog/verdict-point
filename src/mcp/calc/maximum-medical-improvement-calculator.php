<?php
// Port of src/scripts/calculators/mmi-core.js
return ['id' => 'maximum-medical-improvement-calculator', 'core' => 'mmi', 'name' => 'Maximum Medical Improvement Calculator', 'url' => '/tools/maximum-medical-improvement-calculator/',
  'summary' => 'Florida workers comp MMI timeline: end of temporary benefits, start and size of impairment benefits',
  'inputs' => ['start' => [null, null, 'date temporary benefits began', 'type' => 'date'], 'mmi' => [null, null, 'date of maximum medical improvement', 'type' => 'date', 'optional' => true], 'rating' => [0, 100, 'impairment rating %', 'optional' => true],
    'aww' => [0, 1e6, 'average weekly wage $', 'optional' => true], 'maxRate' => [0, 1e5, 'state maximum weekly rate $', 'optional' => true]],
  'compute' => function (array $v): array {
    $DAY = 864e5;
    $start = vp_utc_ms($v['start']); $mmi = vp_utc_ms($v['mmi']);
    if ($start === null) return ['empty' => 'Enter the date temporary benefits began to see the MMI timeline.'];
    $cap = $start + 104 * 7 * $DAY;
    $tempEnd = $mmi !== null && $mmi < $cap ? $mmi : $cap; $capFirst = !($mmi !== null && $mmi < $cap);
    $tempWeeks = max(0, ($tempEnd - $start) / $DAY / 7);
    $iibStart = $tempEnd + $DAY;
    $rating = vp_pos($v['rating']) ? min(100, floor($v['rating'])) : 0;
    $weeks = 0; for ($p = 1; $p <= floor($rating); $p++) $weeks += $p <= 10 ? 2 : ($p <= 15 ? 3 : ($p <= 20 ? 4 : 6));
    $ttd = vp_pos($v['aww']) ? min($v['aww'] * 0.6667, vp_pos($v['maxRate']) ? $v['maxRate'] : INF) : 0;
    $weekly = $ttd * 0.75; $total = $weekly * $weeks;
    $iibEnd = $weeks ? $iibStart + ($weeks * 7 - 1) * $DAY : null;
    $f = 'vp_long_date';
    $rows = [['Temporary benefits began', 'Your entry', $f($start)], ['104-week limit reached', 's. 440.15(2)(a), (4)(e)', $f($cap)], ['Date of MMI', 's. 440.02(12)', $mmi !== null ? $f($mmi) : 'Not entered'], ['Temporary benefits end', $capFirst ? '104 weeks came first' : 'MMI came first', $f($tempEnd)], ['Weeks of temporary benefits', 'Start to end', vp_fixed($tempWeeks, 1)], ['Impairment benefits begin', 's. 440.15(3)(c)', $f($iibStart)]];
    if ($rating) array_push($rows, ['Impairment rating', 'From the certifying doctor', vp_str($rating) . '%'], ['Weeks of impairment benefits', 's. 440.15(3)(g) schedule', (string) $weeks], ['Impairment benefits end', 'Start + weeks', $f($iibEnd)]);
    if ($weekly) array_push($rows, ['Weekly impairment benefit', '75% of the TTD rate (66.67% of AWW)', vp_money2($weekly)], ['Total impairment benefits', 'Weekly × weeks', vp_money2($total)]);
    return ['headline' => ['icon' => 'calendar-check', 'label' => 'Impairment benefits begin', 'value' => $f($iibStart)],
      'tiles' => array_merge([['calendar-x', 'Temporary benefits end', $f($tempEnd), $capFirst ? '104-week limit' : 'At MMI'], ['hourglass', 'Weeks of temporary benefits', vp_fixed($tempWeeks, 1), 'Of 104 allowed']], $rating ? [['list-details', 'Impairment weeks', (string) $weeks, vp_str($rating) . '% rating']] : [], $weekly ? [['cash', 'Total impairment benefits', vp_money2($total), vp_money2($weekly) . ' a week']] : []),
      'notes' => ['Impairment benefits are cut by 50% for each week you earn at least your average weekly wage (s. 440.15(3)(c)). This estimate does not apply that cut.', 'Only the certifying doctor can assign the impairment rating.'],
      'formula' => 'Temporary benefits end at MMI or after 104 weeks, whichever is earlier. Impairment benefits start the next day.',
      'table' => ['caption' => 'Your Florida MMI timeline', 'head' => ['Step', 'Basis', 'Result'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
