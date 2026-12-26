<?php
// Port of src/scripts/calculators/law-firm-kpi-core.js, as tests/support/mcp-adapters.mjs (lawFirmKpi) calls it
$o = fn($label) => [0, 1e12, $label, 'optional' => true];
return ['id' => 'law-firm-kpi-calculator', 'core' => 'adapter:lawFirmKpi', 'name' => 'Law Firm KPI Calculator', 'url' => '/tools/law-firm-kpi-calculator/',
  'summary' => 'utilization, realization, collection, profit margin, per-lawyer and intake conversion KPIs from the figures you enter (any subset)',
  'inputs' => ['totalHours' => $o('total work hours'), 'billableHours' => $o('billable hours'), 'standardValue' => $o('standard value of recorded time $'), 'billedValue' => $o('billed value $'),
    'collectedValue' => $o('collected value $'), 'revenue' => $o('revenue $'), 'expenses' => $o('operating expenses $'), 'lawyers' => $o('lawyers or FTEs'),
    'leads' => $o('leads'), 'consultations' => $o('consultations'), 'newMatters' => $o('new matters'), 'marketingSpend' => $o('marketing spend $')],
  'compute' => function (array $f): array {
    $has = fn($x) => vp_num($x) && is_finite((float) $x);
    $ratio = fn($a, $b, $s = 1) => $has($a) && $has($b) && $b > 0 ? $a / $b * $s : null;
    if ($has($f['billableHours']) && $has($f['totalHours']) && $f['billableHours'] > $f['totalHours']) return ['empty' => 'Billable hours cannot exceed total work hours.'];
    if ($has($f['consultations']) && $has($f['leads']) && $f['consultations'] > $f['leads']) return ['empty' => 'Consultations cannot exceed leads.'];
    if ($has($f['newMatters']) && $has($f['consultations']) && $f['newMatters'] > $f['consultations']) return ['empty' => 'New matters cannot exceed consultations. Enter matters that came from consultations.'];
    $rp = $has($f['revenue']) && $has($f['expenses']);
    $m = fn($section, $key, $label, $unit, $formula, $value, $definition) => compact('section', 'key', 'label', 'unit', 'formula', 'value', 'definition');
    $kpis = [
      $m('time', 'utilization', 'Utilization rate', 'percent', 'Billable hours ÷ total work hours × 100', $ratio($f['billableHours'], $f['totalHours'], 100), 'Share of working time recorded as billable.'),
      $m('billing', 'realization', 'Realization rate', 'percent', 'Billed value ÷ standard value × 100', $ratio($f['billedValue'], $f['standardValue'], 100), 'Share of the standard value of recorded time that is billed.'),
      $m('billing', 'collection', 'Collection rate', 'percent', 'Collected value ÷ billed value × 100', $ratio($f['collectedValue'], $f['billedValue'], 100), 'Share of billed value that is collected.'),
      $m('billing', 'yield', 'Overall billing yield', 'percent', 'Collected value ÷ standard value × 100', $ratio($f['collectedValue'], $f['standardValue'], 100), 'Share of the standard value of recorded time that is collected.'),
      $m('billing', 'effectiveRate', 'Effective collected rate', 'moneyPerHour', 'Collected value ÷ billable hours', $ratio($f['collectedValue'], $f['billableHours']), 'Cash collected for each billable hour recorded.'),
      $m('profit', 'margin', 'Operating profit margin', 'percent', '(Revenue − operating expenses) ÷ revenue × 100', $rp && $f['revenue'] > 0 ? ($f['revenue'] - $f['expenses']) / $f['revenue'] * 100 : null, 'Share of revenue left after operating expenses.'),
      $m('profit', 'profit', 'Operating profit', 'money', 'Revenue − operating expenses', $rp ? $f['revenue'] - $f['expenses'] : null, 'Revenue left after operating expenses, before owner compensation if it is not counted as an expense.'),
      $m('profit', 'revenuePerLawyer', 'Revenue per lawyer or FTE', 'money', 'Revenue ÷ lawyers or FTEs', $ratio($f['revenue'], $f['lawyers']), 'Revenue divided by the headcount measure you choose.'),
      $m('profit', 'profitPerLawyer', 'Operating profit per lawyer or FTE', 'money', '(Revenue − operating expenses) ÷ lawyers or FTEs', $rp ? $ratio($f['revenue'] - $f['expenses'], $f['lawyers']) : null, 'Operating profit divided by the headcount measure you choose. Negative when expenses exceed revenue.'),
      $m('intake', 'leadToConsult', 'Lead-to-consultation rate', 'percent', 'Consultations ÷ leads × 100', $ratio($f['consultations'], $f['leads'], 100), 'Share of leads that become consultations.'),
      $m('intake', 'consultToClient', 'Consultation-to-client rate', 'percent', 'New matters ÷ consultations × 100', $ratio($f['newMatters'], $f['consultations'], 100), 'Share of consultations that become new matters.'),
      $m('intake', 'leadToClient', 'Lead-to-client conversion rate', 'percent', 'New matters ÷ leads × 100', $ratio($f['newMatters'], $f['leads'], 100), 'Share of all leads that become new matters.'),
      $m('intake', 'costPerLead', 'Cost per lead', 'money', 'Marketing spend ÷ leads', $ratio($f['marketingSpend'], $f['leads']), 'Marketing spend for each lead.'),
      $m('intake', 'cac', 'Client acquisition cost', 'money', 'Marketing spend ÷ new matters', $ratio($f['marketingSpend'], $f['newMatters']), 'Marketing spend for each new matter.'),
    ];
    foreach ($kpis as $k) if ($k['value'] !== null) return ['kpis' => $kpis];
    return ['empty' => 'Enter the figures for at least one KPI, such as billable hours and total work hours.'];
  }];
