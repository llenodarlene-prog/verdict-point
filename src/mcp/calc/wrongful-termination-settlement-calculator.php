<?php
// Port of src/scripts/calculators/wrongful-termination-core.js (logic in _settlement.php)
return ['id' => 'wrongful-termination-settlement-calculator', 'core' => 'wrongful-termination', 'name' => 'Wrongful Termination Settlement Calculator', 'url' => '/tools/wrongful-termination-settlement-calculator/',
  'summary' => 'illustrative back pay, front pay and damages scenario, with the federal Title VII and ADA caps',
  'inputs' => ['annualPay' => [0, 1e8, 'annual pay $'], 'annualBenefits' => [0, 1e8, 'annual benefits $', 'optional' => true], 'monthsOut' => [0, 600, 'months since the job ended'], 'interimEarnings' => [0, 1e8, 'earnings from other work since $', 'optional' => true],
    'frontMonths' => [0, 600, 'front pay months', 'optional' => true], 'futureEarnings' => [0, 1e7, 'expected monthly earnings during front pay $', 'optional' => true], 'claim' => [null, null, 'claim type', 'choices' => ['title-vii', 'adea-epa', 'other']],
    'employerSize' => [null, null, 'employer size', 'choices' => ['15-100', '101-200', '201-500', '501+']], 'otherDamages' => [0, 1e9, 'compensatory and punitive damages to test $', 'optional' => true], 'feePct' => [0, 100, 'attorney fee %', 'optional' => true], 'willful' => [null, null, 'intentional (willful) violation', 'type' => 'bool']],
  'compute' => fn(array $v): array => vp_wrongful_termination($v)];
