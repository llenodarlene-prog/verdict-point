<?php
// Port of src/scripts/calculators/dog-bite-core.js
return ['id' => 'dog-bite-settlement-calculator', 'core' => 'dog-bite', 'name' => 'Dog Bite Settlement Calculator', 'url' => '/tools/dog-bite-settlement-calculator/',
  'summary' => 'illustrative dog bite claim value with the Florida strict liability and sign rules',
  'inputs' => ['state' => [null, null, 'state', 'choices' => ['florida', 'other']], 'sign' => [null, null, 'a Bad Dog sign was displayed', 'type' => 'bool'], 'under6' => [null, null, 'the person bitten was under 6', 'type' => 'bool'], 'ownerNeg' => [null, null, 'owner negligence caused the damages', 'type' => 'bool'], 'medical' => [0, 1e9, 'medical bills to date $', 'optional' => true], 'futureMedical' => [0, 1e9, 'future medical care $', 'optional' => true], 'lostWages' => [0, 1e9, 'lost wages to date $', 'optional' => true], 'futureWages' => [0, 1e9, 'future lost earnings $', 'optional' => true], 'otherCosts' => [0, 1e9, 'other out-of-pocket costs $', 'optional' => true], 'nonEconomic' => [0, 1e9, 'pain and suffering figure to test $', 'optional' => true], 'faultPct' => [0, 100, 'your share of fault %', 'optional' => true], 'policyLimit' => [0, 1e9, 'policy limit $', 'optional' => true], 'feePct' => [0, 100, 'attorney fee %', 'optional' => true], 'caseCosts' => [0, 1e9, 'case costs $', 'optional' => true], 'liens' => [0, 1e9, 'medical liens $', 'optional' => true]],
  'compute' => function (array $v): array {
    $r = vp_car_accident(['property' => 0] + $v);
    if (isset($r['empty'])) return $r;
    if ($v['state'] === 'florida' && $v['sign'] && !$v['under6'] && !$v['ownerNeg']) {
      return ['headline' => ['icon' => 'scale', 'label' => 'Florida strict liability with a "Bad Dog" sign', 'value' => '$0'], 'tiles' => [],
        'notes' => ['Florida s. 767.04 says the owner is not liable if a "Bad Dog" sign was prominently displayed, unless the person bitten was under 6 or the owner\'s negligence caused the damages. A negligence claim may still be possible, so ask a lawyer.'],
        'formula' => 'Florida s. 767.04 sign exception.', 'table' => ['caption' => 'Florida dog bite rule', 'head' => ['Item', 'Basis', 'Amount'], 'rows' => [['Strict liability recovery', 's. 767.04 sign exception', '$0']]], 'summary' => ['Florida strict liability with a "Bad Dog" sign: $0 (s. 767.04)']];
    }
    $notes = array_values(array_filter($r['notes'], fn($n) => !str_starts_with($n, 'States have different rules')));
    if ($v['state'] === 'florida') array_unshift($notes, 'Florida makes the owner liable regardless of the dog\'s past behavior, and reduces that liability by the bitten person\'s share of negligence (s. 767.04). Negligence claims generally must be filed within two years (s. 95.11(5)(a)).');
    else array_unshift($notes, 'States differ: some use strict liability for dog bites and others require proof the owner knew the dog was dangerous. Check your state\'s rule.');
    $r['notes'] = $notes;
    return $r;
  }];
