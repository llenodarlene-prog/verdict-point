<?php
// Port of src/scripts/calculators/personal-injury-core.js
return ['id' => 'personal-injury-settlement-calculator', 'core' => 'personal-injury', 'name' => 'Personal Injury Settlement Calculator', 'url' => '/tools/personal-injury-settlement-calculator/',
  'summary' => 'illustrative personal injury claim value with Florida modified comparative fault',
  'inputs' => ['injury' => [null, null, 'injury type', 'choices' => ['general', 'knee']], 'state' => [null, null, 'state', 'choices' => ['florida', 'other']], 'medNeg' => [null, null, 'medical negligence claim', 'type' => 'bool'], 'medical' => [0, 1e9, 'medical bills to date $', 'optional' => true], 'futureMedical' => [0, 1e9, 'future medical care $', 'optional' => true], 'lostWages' => [0, 1e9, 'lost wages to date $', 'optional' => true], 'futureWages' => [0, 1e9, 'future lost earnings $', 'optional' => true], 'property' => [0, 1e9, 'property damage $', 'optional' => true], 'otherCosts' => [0, 1e9, 'other out-of-pocket costs $', 'optional' => true], 'nonEconomic' => [0, 1e9, 'pain and suffering figure to test $', 'optional' => true], 'faultPct' => [0, 100, 'your share of fault %', 'optional' => true], 'policyLimit' => [0, 1e9, 'policy limit $', 'optional' => true], 'feePct' => [0, 100, 'attorney fee %', 'optional' => true], 'caseCosts' => [0, 1e9, 'case costs $', 'optional' => true], 'liens' => [0, 1e9, 'medical liens $', 'optional' => true]],
  'compute' => function (array $v): array {
    $r = vp_car_accident($v);
    if (isset($r['empty'])) return $r;
    $fault = min(100, vp_pos($v['faultPct']) ? $v['faultPct'] : 0);
    if ($v['state'] === 'florida' && $fault > 50 && !$v['medNeg']) {
      return ['headline' => ['icon' => 'scale', 'label' => 'Florida recovery at this fault share', 'value' => '$0'], 'tiles' => [['chart-bar', 'Your share of fault', vp_str($fault) . '%', 'More than 50%']],
        'notes' => ['Florida s. 768.81(6) says a party found greater than 50 percent at fault for their own harm may not recover any damages. The rule does not apply to medical negligence claims under chapter 766.'],
        'formula' => 'Florida modified comparative fault: recovery is reduced by your share of fault, and barred above 50%.', 'table' => ['caption' => 'Florida fault rule', 'head' => ['Item', 'Basis', 'Amount'], 'rows' => [['Recovery', 's. 768.81(6)', '$0']]], 'summary' => ['Florida recovery at this fault share: $0 (s. 768.81(6))']];
    }
    $notes = $r['notes'];
    if ($v['state'] === 'florida') array_unshift($notes, 'Florida reduces recovery by your share of fault and bars it above 50% (s. 768.81). Most negligence claims must be filed within two years (s. 95.11(5)(a)).');
    if ($v['injury'] === 'knee') $notes[] = 'Knee injuries often involve future care, such as physical therapy, injections, or surgery. Use the future medical field for any costs your doctor has estimated, and keep the records that support them.';
    $r['notes'] = $notes;
    return $r;
  }];
