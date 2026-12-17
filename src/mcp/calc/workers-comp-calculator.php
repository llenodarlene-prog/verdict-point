<?php
// Port of src/scripts/calculators/workers-comp-core.js
return ['id' => 'workers-comp-calculator', 'core' => 'workers-comp', 'name' => 'Workers Comp Calculator', 'url' => '/tools/workers-comp-calculator/',
  'summary' => 'temporary total and partial disability workers comp benefits for Florida, Georgia or Texas',
  'inputs' => ['state' => [null, null, 'state', 'choices' => ['florida', 'georgia', 'texas']], 'txYear' => [null, null, 'Texas fiscal year of injury', 'choices' => ['2027', '2026', '2025']], 'aww' => [0, 1e6, 'average weekly wage $'],
    'year' => [null, null, 'Florida injury year', 'choices' => ['2026', '2025']], 'ttdWeeks' => [0, 520, 'weeks of total disability', 'integer' => true, 'optional' => true], 'tpdWeeks' => [0, 520, 'weeks of partial disability', 'integer' => true, 'optional' => true], 'post' => [0, 1e6, 'weekly earnings after the injury $', 'optional' => true]],
  'compute' => function (array $v): array {
    $GA_TPD_MAX = 533; $MAX_WEEKS = 104;
    $nn = fn($x) => vp_num($x) && $x >= 0;
    if ($v['state'] === 'georgia') {
      $ttdW = min(vp_pos($v['ttdWeeks']) ? $v['ttdWeeks'] : 0, 400); $tpdW = min(vp_pos($v['tpdWeeks']) ? $v['tpdWeeks'] : 0, 350);
      if (!vp_pos($v['aww']) || !($ttdW + $tpdW > 0)) return ['empty' => 'Enter the average weekly wage and the weeks of total or partial disability.'];
      if ($tpdW && !$nn($v['post'])) return ['empty' => 'Enter weekly earnings after the injury for the partial disability weeks. Enter 0 if none.'];
      $ttd = vp_ga_weekly($v['aww']); $tpd = $tpdW ? vp_round2(max(0, min($GA_TPD_MAX, ($v['aww'] - $v['post']) * 2 / 3))) : 0;
      $days = (($v['ttdWeeks'] ?: 0) + ($v['tpdWeeks'] ?: 0)) * 7; $waiting = $ttdW && $days < 21 ? $ttd : 0;
      $total = vp_round2($ttd * $ttdW + $tpd * $tpdW - $waiting);
      $rows = [];
      if ($ttdW) array_push($rows, ['Temporary total disability rate', 'Two-thirds of ' . vp_money2($v['aww']) . ', between ' . vp_money2(VP_GA_MIN) . ' and ' . vp_money2(VP_GA_MAX) . ' (34-9-261)', vp_money2($ttd)], ['Total disability, ' . vp_str($ttdW) . ' weeks', vp_str($ttdW) . ' × ' . vp_money2($ttd), vp_money2(vp_round2($ttd * $ttdW))]);
      if ($tpdW) array_push($rows, ['Temporary partial disability rate', 'Two-thirds of (' . vp_money2($v['aww']) . ' − ' . vp_money2($v['post']) . '), at most ' . vp_money2($GA_TPD_MAX) . ' (34-9-262)', vp_money2($tpd)], ['Partial disability, ' . vp_str($tpdW) . ' weeks', vp_str($tpdW) . ' × ' . vp_money2($tpd), vp_money2(vp_round2($tpd * $tpdW))]);
      if ($waiting) $rows[] = ['First 7 days', 'Unpaid unless off 21 consecutive days (34-9-220)', '−' . vp_money2($waiting)];
      $rows[] = ['Estimated temporary disability benefits', '', vp_money2($total)];
      $notes = ['Georgia pays total disability for up to 400 weeks and partial disability for up to 350 weeks from the date of injury. The $800 and $533 maximums apply to injuries on or after July 1, 2023.'];
      if ($days >= 21) $notes[] = 'Because the incapacity lasted at least 21 days, the first 7 days are paid too (34-9-220).';
      return ['headline' => ['icon' => 'scale', 'label' => 'Estimated Georgia temporary disability benefits', 'value' => vp_money2($total)], 'tiles' => array_merge([['receipt-2', 'Total disability rate', vp_money2($ttd), 'Per week']], $tpdW ? [['receipt-2', 'Partial disability rate', vp_money2($tpd), 'Per week']] : [], [['calendar-event', 'Weeks counted', vp_str($ttdW + $tpdW), 'Total plus partial']]), 'notes' => $notes,
        'formula' => 'Georgia: total disability = two-thirds of the wage ($50 to $800). Partial disability = two-thirds of the wage loss (at most $533). First 7 days unpaid unless off 21 consecutive days.', 'table' => ['caption' => 'How the Georgia estimate adds up', 'head' => ['Step', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
    }
    if ($v['state'] === 'texas') {
      $weeks = (vp_pos($v['ttdWeeks']) ? $v['ttdWeeks'] : 0) + (vp_pos($v['tpdWeeks']) ? $v['tpdWeeks'] : 0);
      if (!vp_pos($v['aww']) || !($weeks > 0)) return ['empty' => 'Enter the average weekly wage and the weeks of lost wages.'];
      $fy = vp_tx_rates($v['txYear']); $post = vp_pos($v['post']) ? $v['post'] : 0;
      $total0 = vp_pos($v['ttdWeeks']) ? vp_round2(min($fy['tibMax'], max($fy['tibMin'], $v['aww'] * 0.7))) : 0;
      $part = vp_pos($v['tpdWeeks']) ? vp_round2(min($fy['tibMax'], max(0, ($v['aww'] - $post) * 0.7))) : 0;
      $total = vp_round2($total0 * ($v['ttdWeeks'] ?: 0) + $part * ($v['tpdWeeks'] ?: 0));
      $rows = [];
      if (vp_pos($v['ttdWeeks'])) array_push($rows, ['Weekly benefit with no earnings', '70% of ' . vp_money2($v['aww']) . ', between ' . vp_money2($fy['tibMin']) . ' and ' . vp_money2($fy['tibMax']), vp_money2($total0)], [vp_str($v['ttdWeeks']) . ' weeks off work', '', vp_money2(vp_round2($total0 * $v['ttdWeeks']))]);
      if (vp_pos($v['tpdWeeks'])) array_push($rows, ['Weekly benefit with reduced earnings', '70% of (' . vp_money2($v['aww']) . ' − ' . vp_money2($post) . '), up to ' . vp_money2($fy['tibMax']), vp_money2($part)], [vp_str($v['tpdWeeks']) . ' weeks of reduced earnings', '', vp_money2(vp_round2($part * $v['tpdWeeks']))]);
      $rows[] = ['Estimated temporary income benefits', '', vp_money2($total)];
      return ['headline' => ['icon' => 'scale', 'label' => 'Estimated Texas temporary income benefits', 'value' => vp_money2($total)], 'tiles' => [['receipt-2', 'Weekly maximum', vp_money2($fy['tibMax']), "Injuries {$fy['label']}"], ['calendar-event', 'Weeks counted', vp_str($weeks), 'As entered']],
        'notes' => ['Texas Labor Code s. 408.103 sets temporary income benefits at 70% of the difference between the average weekly wage and post-injury earnings. Workers earning less than $10 an hour get 75% for the first 26 weeks, which this estimate does not apply. Benefits stop at maximum medical improvement. The waiting period is not modeled.'],
        'formula' => 'Texas: 70% × (average weekly wage − weekly earnings after the injury), within the TDI maximum and minimum for the fiscal year of injury.', 'table' => ['caption' => 'How the Texas estimate adds up', 'head' => ['Step', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
    }
    $year = vp_year($v['year']);
    if (!vp_pos($v['aww'])) return ['empty' => 'Enter the average weekly wage and the weeks of disability.'];
    $ttdIn = $v['ttdWeeks'] ?? 0; $tpdIn = $v['tpdWeeks'] ?? 0;
    if (!($ttdIn + $tpdIn > 0)) return ['empty' => 'Enter weeks of total or partial disability.'];
    if ($tpdIn > 0 && !$nn($v['post'])) return ['empty' => 'Enter weekly earnings after the injury for the partial disability weeks. Enter 0 if none.'];
    $ttdWeeks = min($ttdIn, $MAX_WEEKS); $tpdWeeks = min($tpdIn, $MAX_WEEKS - $ttdWeeks);
    $capped = $ttdIn + $tpdIn > $MAX_WEEKS;
    $ttd = vp_fl_ttd($v['aww'], $year);
    $tpd = 0;
    if ($tpdWeeks > 0) { $max = VP_FL_MAX[$year] ?? null; $tpd = !vp_pos($v['aww']) || !$max || !$nn($v['post']) ? null : vp_round2(max(0, min(0.8 * (0.8 * $v['aww'] - $v['post']), $v['aww'] * 0.6667, $max))); }
    $days = ($ttdIn + $tpdIn) * 7;
    $waiting = $days > 21 ? 0 : vp_round2(($ttdWeeks > 0 ? $ttd : $tpd) * min(1, $ttdWeeks > 0 ? $ttdWeeks : $tpdWeeks));
    $ttdTotal = vp_round2($ttd * $ttdWeeks); $tpdTotal = vp_round2($tpd * $tpdWeeks);
    $total = vp_round2($ttdTotal + $tpdTotal - $waiting);
    $rows = [['Temporary total disability rate', '66.67% of ' . vp_money2($v['aww']) . ', capped at ' . vp_money2(VP_FL_MAX[$year]), vp_money2($ttd)]];
    if ($ttdWeeks) $rows[] = ['Total disability, ' . vp_str($ttdWeeks) . ' weeks', vp_str($ttdWeeks) . ' × ' . vp_money2($ttd), vp_money2($ttdTotal)];
    if ($tpdWeeks) array_push($rows, ['Temporary partial disability rate', '80% × (80% of ' . vp_money2($v['aww']) . ' − ' . vp_money2($v['post']) . '), capped at 66.67% of the wage', vp_money2($tpd)], ['Partial disability, ' . vp_str($tpdWeeks) . ' weeks', vp_str($tpdWeeks) . ' × ' . vp_money2($tpd), vp_money2($tpdTotal)]);
    if ($waiting) $rows[] = ['7-day waiting period', 'Not paid when disability lasts 21 days or less (s. 440.12(1))', '−' . vp_money2($waiting)];
    $rows[] = ['Estimated temporary disability benefits', '', vp_money2($total)];
    $notes = ['Temporary benefits stop at maximum medical improvement or after 104 weeks, whichever comes first. After that, any permanent impairment is rated and paid as impairment income benefits. This estimate leaves out medical benefits, settlements, attorney fees, and offsets.'];
    if ($capped) array_unshift($notes, "Florida caps temporary total and partial benefits at $MAX_WEEKS weeks combined, so only $MAX_WEEKS weeks are counted.");
    if ($days > 21) $notes[] = 'Because the disability lasts more than 21 days, the first 7 days are paid too.';
    return ['headline' => ['icon' => 'scale', 'label' => 'Estimated Florida temporary disability benefits', 'value' => vp_money2($total)],
      'tiles' => array_merge([['receipt-2', 'Weekly total disability rate', vp_money2($ttd), "$year maximum " . vp_money2(VP_FL_MAX[$year])]], $tpdWeeks ? [['receipt-2', 'Weekly partial disability rate', vp_money2($tpd), 'Based on post-injury earnings']] : [], [['calendar-event', 'Weeks counted', vp_str($ttdWeeks + $tpdWeeks), "Up to $MAX_WEEKS combined"]]),
      'notes' => $notes,
      'formula' => 'Florida s. 440.15: total disability pays 66.67% of the average weekly wage, up to the yearly maximum (minimum ' . vp_money2(VP_FL_MIN) . '). Partial disability pays 80% of the gap between 80% of the wage and post-injury earnings, up to 66.67% of the wage. Both share a 104-week limit.',
      'table' => ['caption' => 'How the Florida estimate adds up', 'head' => ['Step', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
