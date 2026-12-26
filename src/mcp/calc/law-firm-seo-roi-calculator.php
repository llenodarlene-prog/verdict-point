<?php
// Port of src/scripts/calculators/law-firm-seo-roi-core.js, as tests/support/mcp-adapters.mjs (lawFirmSeoRoi) calls it
$inputs = ['monthlyCost' => [0, 1e12, 'monthly SEO cost $', 'optional' => true], 'setupCost' => [0, 1e12, 'one-time setup cost $', 'optional' => true],
  'months' => [1, 60, 'months to model', 'integer' => true, 'optional' => true], 'rampMonths' => [0, 36, 'months to reach full traffic', 'integer' => true, 'optional' => true],
  'feePerMatter' => [0, 1e12, 'average fee per new matter $', 'optional' => true], 'margin' => [0, 100, 'profit margin on fees %', 'optional' => true]];
foreach (['low', 'base', 'high'] as $s) {
  $inputs["$s.visits"] = [0, 1e12, "$s scenario: monthly organic visits at full traffic", 'optional' => true];
  $inputs["$s.visitToLead"] = [0, 100, "$s scenario: visit-to-lead rate %", 'optional' => true];
  $inputs["$s.leadToConsult"] = [0, 100, "$s scenario: lead-to-consultation rate %", 'optional' => true];
  $inputs["$s.consultToClient"] = [0, 100, "$s scenario: consultation-to-client rate %", 'optional' => true];
}
return ['id' => 'law-firm-seo-roi-calculator', 'core' => 'adapter:lawFirmSeoRoi', 'name' => 'Law Firm SEO ROI Calculator', 'url' => '/tools/law-firm-seo-roi-calculator/',
  'summary' => 'SEO return on investment, payback month and break-even clients for low, base and high funnel scenarios, using only your own assumptions',
  'inputs' => $inputs,
  'compute' => function (array $v): array {
    $shared = []; $funnels = [];
    foreach (['monthlyCost', 'setupCost', 'months', 'rampMonths', 'feePerMatter', 'margin'] as $k) if (vp_num($v[$k])) $shared[$k] = $v[$k];
    $fk = ['visits', 'visitToLead', 'leadToConsult', 'consultToClient'];
    foreach (['low', 'base', 'high'] as $s) { $funnels[$s] = []; foreach ($fk as $k) if (vp_num($v["$s.$k"])) $funnels[$s][$k] = $v["$s.$k"]; }
    foreach (['months' => [1, 60], 'rampMonths' => [0, 36]] as $k => [$lo, $hi]) if (isset($shared[$k]) && (floor((float) $shared[$k]) != $shared[$k] || $shared[$k] < $lo || $shared[$k] > $hi)) return ['empty' => "$k: Enter a whole number from $lo to $hi."];
    if (isset($shared['margin']) && $shared['margin'] > 100) return ['empty' => 'margin: Enter a margin from 0 to 100 percent.'];
    foreach (['low', 'base', 'high'] as $s) foreach (['visitToLead', 'leadToConsult', 'consultToClient'] as $k) if (isset($funnels[$s][$k]) && $funnels[$s][$k] > 100) return ['empty' => "$s.$k: Enter a rate from 0 to 100 percent."];
    $shared += ['setupCost' => 0, 'rampMonths' => 0];
    $ready = array_values(array_filter(['low', 'base', 'high'], fn($s) => count($funnels[$s]) === 4));
    if (count($shared) < 6 || !$ready) return ['empty' => 'Add your costs, fees, and margin, then fill in at least one scenario to see ROI, payback, and break-even clients.'];
    $scenarios = [];
    foreach ($ready as $s) {
      $f = $funnels[$s]; $months = (int) $shared['months']; $rampMonths = $shared['rampMonths'];
      $fullClients = $f['visits'] * $f['visitToLead'] / 100 * $f['leadToConsult'] / 100 * $f['consultToClient'] / 100;
      $profitPerClient = $shared['feePerMatter'] * $shared['margin'] / 100;
      $cost = 0; $contribution = 0; $clients = 0; $leads = 0; $consults = 0; $revenue = 0; $payback = null;
      for ($m = 1; $m <= $months; $m++) {
        $ramp = $rampMonths > 0 ? min($m / $rampMonths, 1) : 1;
        $monthLeads = $f['visits'] * $ramp * $f['visitToLead'] / 100;
        $monthClients = $fullClients * $ramp;
        $leads += $monthLeads; $consults += $monthLeads * $f['leadToConsult'] / 100; $clients += $monthClients;
        $revenue += $monthClients * $shared['feePerMatter']; $contribution += $monthClients * $profitPerClient;
        $cost += $shared['monthlyCost'] + ($m === 1 ? $shared['setupCost'] : 0);
        if ($payback === null && $cost > 0 && $contribution >= $cost) $payback = $m;
      }
      $scenarios[$s] = ['leads' => $leads, 'consults' => $consults, 'clients' => $clients, 'revenue' => $revenue, 'profit' => $contribution, 'cost' => $cost, 'net' => $contribution - $cost,
        'roi' => $cost > 0 ? ($contribution - $cost) / $cost * 100 : null, 'paybackMonth' => $payback, 'breakEvenClients' => $profitPerClient > 0 ? $cost / $profitPerClient : null, 'costPerClient' => $clients > 0 ? $cost / $clients : null];
    }
    return ['lead' => isset($scenarios['base']) ? 'base' : $ready[0], 'months' => $shared['months'], 'scenarios' => $scenarios];
  }];
