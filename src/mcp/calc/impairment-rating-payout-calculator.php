<?php
// Port of src/scripts/calculators/ppd-core.js
$GA_WEEKS = ['body' => ['Body as a whole', 300], 'arm' => ['Arm', 225], 'leg' => ['Leg', 225], 'hand' => ['Hand', 160], 'foot' => ['Foot', 135], 'thumb' => ['Thumb', 60], 'index' => ['Index finger', 40], 'middle' => ['Middle finger', 35], 'ring' => ['Ring finger', 30], 'little' => ['Little finger', 25], 'great-toe' => ['Great toe', 30], 'toe' => ['Other toe', 20], 'hearing-one' => ['Hearing, one ear', 75], 'hearing-both' => ['Hearing, both ears', 150], 'eye' => ['Vision, one eye', 150]];
return ['id' => 'impairment-rating-payout-calculator', 'core' => 'ppd', 'name' => 'Impairment Rating Payout Calculator', 'url' => '/tools/impairment-rating-payout-calculator/',
  'summary' => 'workers comp impairment or permanent partial disability benefits for Florida, Texas or Georgia',
  'inputs' => ['state' => [null, null, 'state', 'choices' => ['florida', 'texas', 'georgia']], 'aww' => [0, 1e6, 'average weekly wage $'], 'rating' => [0, 100, 'impairment rating %'],
    'year' => [null, null, 'Florida injury year', 'choices' => ['2026', '2025']], 'workWeeks' => [0, 1000, 'Florida weeks earning at or above the average weekly wage', 'integer' => true, 'optional' => true],
    'bodyPart' => [null, null, 'Georgia body part', 'choices' => array_keys($GA_WEEKS)], 'txYear' => [null, null, 'Texas fiscal year of injury', 'choices' => ['2027', '2026', '2025']],
    'txMax' => [0, 1e5, 'Texas weekly maximum override $', 'optional' => true], 'txMin' => [0, 1e5, 'Texas weekly minimum override $', 'optional' => true]],
  'compute' => function (array $v) use ($GA_WEEKS): array {
    $result = function ($label, $weekly, $weeks, $rows, $notes, $formula, $tiles) {
      $total = vp_round2($weekly * $weeks); $rows[] = ['Estimated total', '', vp_money2($total)];
      return ['headline' => ['icon' => 'scale', 'label' => $label, 'value' => vp_money2($total)], 'tiles' => [['receipt-2', 'Weekly benefit', vp_money2($weekly), $tiles[0]], ['calendar-event', 'Benefit weeks', vp_str($weeks), $tiles[1]]], 'notes' => $notes, 'formula' => $formula, 'table' => ['caption' => 'How the estimate adds up', 'head' => ['Step', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
    };
    if ($v['state'] === 'texas') {
      if (!vp_pos($v['aww']) || !(vp_num($v['rating']) && $v['rating'] >= 1) || $v['rating'] > 100) return ['empty' => 'Enter the average weekly wage and an impairment rating from 1 to 100.'];
      $fy = vp_tx_rates($v['txYear']); $max = vp_pos($v['txMax']) ? $v['txMax'] : $fy['iibMax']; $min = vp_pos($v['txMin']) ? $v['txMin'] : $fy['iibMin'];
      $w = $v['aww'] * 0.7; if ($max > 0) $w = min($w, $max); if ($min > 0) $w = max($w, $min); $weekly = vp_round2($w);
      $r = floor($v['rating']); $weeks = $r * 3;
      $rows = [['Weekly impairment income benefit', '70% of ' . vp_money2($v['aww']) . ', between ' . vp_money2($min) . ' and ' . vp_money2($max) . ' (' . (vp_pos($v['txMax']) ? 'your figures' : "TDI, injuries {$fy['label']}") . ')', vp_money2($weekly)], ['Weeks of benefits', '3 weeks × ' . vp_str($r) . '% (s. 408.121)', vp_str($weeks) . ' weeks']];
      return $result('Estimated Texas impairment income benefits', $weekly, $weeks, $rows, ['Texas pays impairment income benefits from the day after maximum medical improvement (s. 408.121). The weekly maximum is 70% of the state average weekly wage and the minimum is 15%, set each fiscal year and fixed by your date of injury (s. 408.061, 408.062). The calculator uses the Texas Department of Insurance table for the fiscal year you choose.'], 'Texas: weekly benefit = 70% of the average weekly wage, within the yearly maximum and minimum. Weeks = 3 × impairment rating.', ['70% of the wage', vp_str($r) . '% rating']);
    }
    if ($v['state'] === 'georgia') {
      if (!vp_pos($v['aww']) || !vp_pos($v['rating']) || $v['rating'] > 100) return ['empty' => 'Enter the average weekly wage and a disability rating from 1 to 100.'];
      $part = $GA_WEEKS[$v['bodyPart']] ?? $GA_WEEKS['body']; $weekly = vp_ga_weekly($v['aww']); $weeks = vp_round2($v['rating'] / 100 * $part[1]);
      $rows = [['Weekly benefit', 'Two-thirds of ' . vp_money2($v['aww']) . ', between ' . vp_money2(VP_GA_MIN) . ' and ' . vp_money2(VP_GA_MAX), vp_money2($weekly)], ['Weeks of benefits', vp_str($v['rating']) . '% × ' . $part[1] . ' maximum weeks for ' . strtolower($part[0]) . ' (34-9-263(c))', vp_str($weeks) . ' weeks']];
      return $result('Estimated Georgia permanent partial disability benefits', $weekly, $weeks, $rows, ['Georgia pays these benefits only after temporary total or partial benefits end (34-9-263(b)). Ratings must use the AMA Guides, fifth edition (34-9-263(d)). The $800 maximum applies to injuries on or after July 1, 2023.'], 'Georgia: weekly benefit = two-thirds of the average weekly wage ($50 minimum, $800 maximum). Weeks = rating % × the maximum weeks for the body part.', ['Two-thirds of the wage', $part[0]]);
    }
    $year = vp_year($v['year']);
    if (!vp_pos($v['aww'])) return ['empty' => 'Enter the average weekly wage and the impairment rating.'];
    if (!(vp_num($v['rating']) && $v['rating'] >= 1)) return ['empty' => 'Enter an impairment rating of 1% or more to the body as a whole.'];
    if ($v['rating'] > 100) return ['empty' => 'Enter an impairment rating from 1 to 100.'];
    $ttd = vp_fl_ttd($v['aww'], $year); $weekly = vp_round2(min($ttd * 0.75, VP_FL_MAX[$year]));
    $r = floor($v['rating']); $weeks = min($r, 10) * 2 + max(0, min($r, 15) - 10) * 3 + max(0, min($r, 20) - 15) * 4 + max(0, $r - 20) * 6;
    $reduced = min($weeks, max(0, floor($v['workWeeks'] ?? 0)));
    $total = vp_round2($weekly * ($weeks - $reduced) + $weekly * 0.5 * $reduced);
    $rows = [['Temporary total disability rate', '66.67% of ' . vp_money2($v['aww']) . ', capped at ' . vp_money2(VP_FL_MAX[$year]) . " for $year injuries", vp_money2($ttd)], ['Impairment income benefit per week', '75% of the TTD rate (s. 440.15(3)(c))', vp_money2($weekly)], ['Weeks of benefits', vp_str($r) . '% rating under s. 440.15(3)(g)', vp_str($weeks) . ' weeks']];
    if ($reduced) $rows[] = ['Weeks with earnings at or above the average weekly wage', 'Paid at 50% (s. 440.15(3)(c))', vp_str($reduced) . ' weeks'];
    $rows[] = ['Estimated total impairment income benefits', '', vp_money2($total)];
    return ['headline' => ['icon' => 'scale', 'label' => 'Estimated Florida impairment income benefits', 'value' => vp_money2($total)],
      'tiles' => [['receipt-2', 'Weekly benefit', vp_money2($weekly), '75% of the TTD rate'], ['calendar-event', 'Benefit weeks', vp_str($weeks), 'For a ' . vp_str($r) . '% rating'], ['report-money', 'TTD rate used', vp_money2($ttd), "$year maximum " . vp_money2(VP_FL_MAX[$year])]],
      'notes' => ['Florida pays these benefits every two weeks, starting the day after maximum medical improvement or the end of temporary benefits, whichever is earlier. The impairment rating must come from an authorized physician using Florida\'s uniform schedule. This estimate leaves out settlements, attorney fees, offsets, and permanent total disability.'],
      'formula' => 'Florida s. 440.15(3): weekly benefit = 75% × (66.67% × average weekly wage, capped at the yearly maximum). Weeks: 2 per point for 1-10%, 3 per point for 11-15%, 4 per point for 16-20%, 6 per point above 20%. Weeks with earnings at or above the average weekly wage are paid at half.',
      'table' => ['caption' => 'How the Florida estimate adds up', 'head' => ['Step', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
