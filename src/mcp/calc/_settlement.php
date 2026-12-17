<?php
// Shared ports: car-accident-core.js (base for dog bite and personal injury) and wrongful-termination-core.js (base for EEOC).
declare(strict_types=1);

function vp_detail_summary(array $rows, array $notes): array {
    return array_merge(array_map(fn($r) => "{$r[0]}: {$r[2]}" . ($r[1] ? " ({$r[1]})" : ''), $rows), $notes);
}

function vp_car_accident(array $v): array {
    $ECONOMIC = [['medical', 'Medical bills to date'], ['futureMedical', 'Future medical care'], ['lostWages', 'Lost wages to date'], ['futureWages', 'Future lost earnings'], ['property', 'Vehicle and property damage'], ['otherCosts', 'Other out-of-pocket costs']];
    $econRows = []; $economic = 0;
    foreach ($ECONOMIC as [$k, $label]) if (vp_pos($v[$k] ?? null)) $econRows[] = [$label, 'Your figure', vp_money0($v[$k])];
    foreach ($ECONOMIC as [$k]) $economic += vp_pos($v[$k] ?? null) ? $v[$k] : 0;
    $nonEconomic = vp_pos($v['nonEconomic'] ?? null) ? $v['nonEconomic'] : 0;
    if (!$economic && !$nonEconomic) return ['empty' => 'Enter at least one loss, such as medical bills or lost wages, to see a scenario.'];
    $rows = array_merge($econRows, [['Economic losses', 'Sum of the items above', vp_money0($economic)]]);
    if ($nonEconomic) $rows[] = ['Pain and suffering figure to test', 'Your figure; no multiplier applied', vp_money0($nonEconomic)];
    $claim = $economic + $nonEconomic;
    $rows[] = ['Claim value before fault', '', vp_money0($claim)];
    $fault = min(100, vp_pos($v['faultPct'] ?? null) ? $v['faultPct'] : 0);
    $afterFault = $claim * (1 - $fault / 100);
    $notes = [];
    if ($fault) { $rows[] = ['Less your share of fault', vp_str($fault) . '% reduction', '−' . vp_money0($claim - $afterFault)]; $notes[] = 'States have different rules on shared fault, and in some states your share of fault can bar recovery entirely. Check the rule in your state.'; }
    $recoverable = $afterFault;
    if (vp_pos($v['policyLimit'] ?? null) && $afterFault > $v['policyLimit']) { $recoverable = $v['policyLimit']; $rows[] = ['Limited by the policy limit you entered', 'Other sources may cover more', vp_money0($recoverable)]; }
    $fee = $recoverable * (vp_pos($v['feePct'] ?? null) ? min(100, $v['feePct']) : 0) / 100;
    $costs = vp_pos($v['caseCosts'] ?? null) ? $v['caseCosts'] : 0; $liens = vp_pos($v['liens'] ?? null) ? $v['liens'] : 0;
    if ($fee) $rows[] = ['Less attorney fee', vp_str($v['feePct']) . '% of the recovery', '−' . vp_money0($fee)];
    if ($costs) $rows[] = ['Less case costs', 'Your figure', '−' . vp_money0($costs)];
    if ($liens) $rows[] = ['Less medical liens and repayments', 'Your figure', '−' . vp_money0($liens)];
    $net = $recoverable - $fee - $costs - $liens;
    $rows[] = ['Net to you in this scenario', 'Before taxes', vp_money0($net)];
    if ($net < 0) $notes[] = 'Fees, costs, and liens exceed the recovery in this scenario. Lien and fee reductions are often negotiated; ask your lawyer.';
    $n = count($econRows);
    $tiles = [['receipt-2', 'Economic losses', vp_money0($economic), "$n item" . ($n === 1 ? '' : 's')]];
    if ($nonEconomic) $tiles[] = ['scale', 'Pain and suffering tested', vp_money0($nonEconomic), 'Your figure'];
    if ($fault) $tiles[] = ['chart-bar', 'After shared fault', vp_money0($afterFault), vp_str($fault) . '% reduction'];
    $tiles[] = ['wallet', 'Net to you', vp_money0($net), 'After fees, costs, and liens you entered'];
    return ['headline' => ['icon' => 'scale', 'label' => 'Illustrative claim value before fees', 'value' => vp_money0($recoverable)], 'tiles' => $tiles, 'notes' => $notes,
      'formula' => 'Claim value = economic losses + the pain and suffering figure you test, reduced by your share of fault and capped at any policy limit you enter. Net = claim value − fee − costs − liens.',
      'table' => ['caption' => 'How the scenario adds up', 'head' => ['Item', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_detail_summary($rows, $notes)];
}

const VP_CAPS = [['key' => '15-100', 'label' => '15 to 100 employees', 'cap' => 50000], ['key' => '101-200', 'label' => '101 to 200 employees', 'cap' => 100000], ['key' => '201-500', 'label' => '201 to 500 employees', 'cap' => 200000], ['key' => '501+', 'label' => 'More than 500 employees', 'cap' => 300000]];
const VP_CLAIMS = ['title-vii' => ['label' => 'Title VII or ADA (federal)', 'capped' => true, 'liquidated' => false, 'noDamages' => false], 'adea-epa' => ['label' => 'Age (ADEA) or Equal Pay Act (federal)', 'capped' => false, 'liquidated' => true, 'noDamages' => true], 'other' => ['label' => 'State law, contract, or other', 'capped' => false, 'liquidated' => false, 'noDamages' => false]];

function vp_wrongful_termination(array $v): array {
    $pay = $v['annualPay'] ?? null; $benefits = $v['annualBenefits'] ?? 0; $months = $v['monthsOut'] ?? null; $interim = $v['interimEarnings'] ?? 0;
    if (!vp_pos($pay) || !(vp_num($months) && $months >= 0)) return ['empty' => 'Enter your annual pay and the months since your job ended to see a scenario.'];
    $claim = VP_CLAIMS[$v['claim'] ?? ''] ?? VP_CLAIMS['other'];
    $monthly = ($pay + $benefits) / 12;
    $lostToDate = $monthly * $months;
    $backPay = max(0, $lostToDate - $interim);
    $frontMonths = $v['frontMonths'] ?? 0;
    $frontPay = max(0, $monthly * $frontMonths - ($v['futureEarnings'] ?? 0) * $frontMonths);
    $tiles = []; $rows = []; $notes = [];
    $rows[] = ['Lost pay and benefits to date', vp_money0($monthly) . ' a month × ' . vp_str($months) . ' months', vp_money0($lostToDate)];
    if ($interim) $rows[] = ['Less earnings from other work since', 'Mitigation offset you entered', '−' . vp_money0($interim)];
    $rows[] = ['Back pay', 'Not less than zero', vp_money0($backPay)];
    if ($frontMonths) $rows[] = ['Front pay scenario', vp_str($frontMonths) . ' months of the pay gap you entered', vp_money0($frontPay)];
    $damages = 0; $capNote = '';
    $entered = $v['otherDamages'] ?? 0;
    if ($claim['noDamages']) { if ($entered) $notes[] = 'Compensatory and punitive damages are not available for age or Equal Pay Act claims under the EEOC summary, so the amount you entered is not included.'; }
    elseif ($claim['capped'] && $entered) {
        $size = null; foreach (VP_CAPS as $c) if ($c['key'] === ($v['employerSize'] ?? null)) { $size = $c; break; }
        if (!$size) return ['empty' => 'Choose the employer size to apply the federal limit.'];
        $damages = min($entered, $size['cap']);
        $capNote = $entered > $size['cap'] ? 'Limited to ' . vp_money0($size['cap']) . ' for ' . strtolower($size['label']) . ' (42 U.S.C. 1981a(b)(3)).' : 'Within the ' . vp_money0($size['cap']) . ' limit for ' . strtolower($size['label']) . '.';
        $rows[] = ['Compensatory and punitive damages', $capNote, vp_money0($damages)];
    } elseif ($entered) { $damages = $entered; $rows[] = ['Other damages you entered', 'No federal limit applied for this claim type', vp_money0($damages)]; }
    $liquidated = $claim['liquidated'] && ($v['willful'] ?? false) ? $backPay : 0;
    if ($liquidated) $rows[] = ['Liquidated damages', 'Equal to back pay for an intentional violation', vp_money0($liquidated)];
    $gross = $backPay + $frontPay + $damages + $liquidated;
    $rows[] = ['Scenario total before fees', '', vp_money0($gross)];
    $feePct = $v['feePct'] ?? 0;
    $fee = $gross * $feePct / 100;
    if ($feePct) $rows[] = ['Less attorney fee', vp_str($feePct) . '% of the total', '−' . vp_money0($fee)];
    $net = $gross - $fee;
    if ($feePct) $rows[] = ['Scenario after fee', 'Before taxes and costs', vp_money0($net)];
    $tiles[] = ['receipt-2', 'Back pay', vp_money0($backPay), $interim ? 'After the earnings offset' : 'Lost pay and benefits to date'];
    if ($frontMonths) $tiles[] = ['trending-up', 'Front pay scenario', vp_money0($frontPay), vp_str($frontMonths) . ' months'];
    if ($damages) $tiles[] = ['scale', $claim['capped'] ? 'Capped damages' : 'Other damages', vp_money0($damages), $capNote ?: 'As entered'];
    if ($liquidated) $tiles[] = ['scale', 'Liquidated damages', vp_money0($liquidated), 'Equal to back pay'];
    if ($feePct) $tiles[] = ['wallet', 'After attorney fee', vp_money0($net), vp_str($feePct) . '% fee'];
    return ['headline' => ['icon' => 'scale', 'label' => 'Illustrative scenario total', 'value' => vp_money0($gross)], 'tiles' => $tiles, 'notes' => $notes,
      'formula' => 'Back pay = (annual pay + benefits) ÷ 12 × months out − earnings since. Each other line is a figure you entered, limited only where federal law sets a cap.',
      'table' => ['caption' => 'How the scenario adds up', 'head' => ['Item', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_detail_summary($rows, $notes)];
}
