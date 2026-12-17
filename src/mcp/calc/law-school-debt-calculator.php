<?php
// Port of src/scripts/calculators/law-school-debt-core.js
return ['id' => 'law-school-debt-calculator', 'core' => 'law-school-debt', 'name' => 'Law School Debt Calculator', 'url' => '/tools/law-school-debt-calculator/',
  'summary' => 'law school loan balance at repayment, monthly payment and total interest',
  'inputs' => ['perYear' => [0, 1e7, 'borrowed each year $'], 'schoolYears' => [0, 6, 'years of school', 'integer' => true, 'optional' => true], 'rate' => [0, 100, 'interest rate %'],
    'term' => [0, 30, 'repayment term in years', 'integer' => true, 'optional' => true], 'salary' => [0, 1e8, 'expected salary $', 'optional' => true]],
  'compute' => function (array $v): array {
    $payment = function ($principal, $ratePct, $years) { $n = vp_round($years * 12); $r = $ratePct / 100 / 12; if (!($principal > 0) || !($n > 0)) return 0; return $r ? $principal * $r / (1 - (1 + $r) ** -$n) : $principal / $n; };
    $schoolInterest = function ($perYear, $years, $ratePct, $graceMonths = 6) { $i = 0; for ($y = 0; $y < $years; $y++) $i += $perYear * $ratePct / 100 * (($years - $y) + $graceMonths / 12); return $i; };
    if (!vp_pos($v['perYear']) || !(vp_num($v['rate']) && $v['rate'] >= 0)) return ['empty' => 'Enter how much you borrow each year and the interest rate.'];
    $years = vp_pos($v['schoolYears']) ? $v['schoolYears'] : 3; $borrowed = $v['perYear'] * $years;
    $accrued = $schoolInterest($v['perYear'], $years, $v['rate']);
    $principal = $borrowed + $accrued; $term = vp_pos($v['term']) ? $v['term'] : 10; $pay = $payment($principal, $v['rate'], $term);
    $totalPaid = $pay * $term * 12; $interestTotal = $totalPaid - $borrowed;
    $rows = [['Total borrowed', vp_money0($v['perYear']) . ' × ' . vp_str($years) . ' years', vp_money0($borrowed)], ['Interest added before repayment', 'Simple interest at ' . vp_str($v['rate']) . '% until 6 months after graduation', vp_money0($accrued)], ['Balance when repayment starts', '', vp_money0($principal)], ['Monthly payment', vp_str($term) . '-year level payment at ' . vp_str($v['rate']) . '%', vp_money0($pay)], ['Total repaid', '', vp_money0($totalPaid)], ['Total interest cost', 'Total repaid − borrowed', vp_money0($interestTotal)]];
    if (vp_pos($v['salary'])) $rows[] = ['Payment as a share of gross monthly salary', vp_money0($v['salary']) . ' a year', vp_fixed($pay / ($v['salary'] / 12) * 100, 1) . '%'];
    return ['headline' => ['icon' => 'scale', 'label' => 'Estimated monthly payment', 'value' => vp_money0($pay)], 'tiles' => array_merge([['receipt-2', 'Balance at repayment', vp_money0($principal), 'Including accrued interest'], ['report-money', 'Total interest', vp_money0($interestTotal), vp_str($term) . ' years']], vp_pos($v['salary']) ? [['chart-bar', 'Share of salary', vp_fixed($pay / ($v['salary'] / 12) * 100, 1) . '%', 'Gross monthly']] : []),
      'notes' => ['Check current federal loan rates, fees, and borrowing limits on studentaid.gov before you borrow. Income-driven plans and forgiveness programs can change the monthly payment.'], 'formula' => 'Monthly payment = balance × r ÷ (1 − (1 + r)^−n), where r is the monthly rate and n the number of months.',
      'table' => ['caption' => 'Loan math', 'head' => ['Item', 'Basis', 'Amount'], 'rows' => $rows], 'summary' => vp_summary($rows)];
  }];
