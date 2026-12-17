<?php
// Port of src/scripts/calculators/marketing-cac-core.js
return ['id' => 'law-firm-client-acquisition-cost-calculator', 'core' => 'marketing-cac', 'name' => 'Law Firm Client Acquisition Cost Calculator', 'url' => '/tools/law-firm-client-acquisition-cost-calculator/',
  'summary' => 'cost per lead, client acquisition cost and budget for a client target',
  'inputs' => ['spend' => [0, 1e9, 'monthly marketing spend $'], 'leads' => [0, 100000, 'leads a month', 'integer' => true], 'conversion' => [0, 100, 'lead-to-client conversion %', 'optional' => true],
    'avgFee' => [0, 1e9, 'average fee per client $', 'optional' => true], 'targetClients' => [0, 100000, 'target new clients', 'integer' => true, 'optional' => true]],
  'compute' => function (array $v): array {
    if (!vp_pos($v['spend']) || !vp_pos($v['leads'])) return ['empty' => 'Enter your monthly marketing spend and the leads it brought in.'];
    $conv = (vp_pos($v['conversion']) ? min(100, $v['conversion']) : 0) / 100; $clients = $v['leads'] * $conv;
    $cpl = $v['spend'] / $v['leads']; $cac = $clients > 0 ? $v['spend'] / $clients : null; $revenue = $clients * (vp_pos($v['avgFee']) ? $v['avgFee'] : 0);
    $rows = [['Cost per lead', vp_money0($v['spend']) . ' ÷ ' . vp_str($v['leads']) . ' leads', vp_money0($cpl)], ['New clients', vp_str($v['leads']) . ' leads × ' . vp_str(vp_round($conv * 1000) / 10) . '% conversion', vp_fixed($clients, 1)], ['Client acquisition cost', 'Spend ÷ new clients', $cac === null ? 'n/a' : vp_money0($cac)]];
    if (vp_pos($v['avgFee'])) array_push($rows, ['Fee revenue from new clients', vp_fixed($clients, 1) . ' × ' . vp_money0($v['avgFee']), vp_money0($revenue)], ['Revenue per marketing dollar', 'Revenue ÷ spend', vp_fixed($revenue / $v['spend'], 2)]);
    $budget = null;
    if (vp_pos($v['targetClients']) && $cac !== null) { $budget = $v['targetClients'] * $cac; $rows[] = ['Budget for your target', vp_str($v['targetClients']) . ' clients × ' . vp_money0($cac) . ' CAC, if it holds', vp_money0($budget)]; }
    return ['headline' => ['icon' => 'scale', 'label' => 'Client acquisition cost', 'value' => $cac === null ? 'n/a' : vp_money0($cac)], 'tiles' => array_merge([['receipt-2', 'Cost per lead', vp_money0($cpl), vp_str($v['leads']) . ' leads'], ['chart-bar', 'New clients', vp_fixed($clients, 1), 'Per month']], $budget ? [['report-money', 'Budget for target', vp_money0($budget), vp_str($v['targetClients']) . ' clients']] : []),
      'notes' => ['Track leads and signed clients by channel. A blended figure can hide one channel that costs far more per client than the others.'], 'formula' => 'CAC = marketing spend ÷ new clients. New clients = leads × conversion rate.',
      'table' => ['caption' => 'Marketing math', 'head' => ['Item', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
