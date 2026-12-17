<?php
// Port of src/scripts/calculators/payment-processing-fee-core.js
return ['id' => 'payment-processing-fee-calculator', 'core' => 'payment-processing-fee', 'name' => 'Payment Processing Fee Calculator', 'url' => '/tools/payment-processing-fee-calculator/',
  'summary' => 'monthly card and eCheck processing fees, effective rate and the saving from shifting volume to eCheck',
  'inputs' => ['cardVolume' => [0, 1e10, 'monthly card volume $'], 'cardCount' => [0, 1000000, 'number of card payments', 'integer' => true], 'cardRate' => [0, 100, 'card rate %'], 'cardFixed' => [0, 1e4, 'fixed fee per card payment $', 'optional' => true],
    'achVolume' => [0, 1e10, 'monthly eCheck volume $', 'optional' => true], 'achCount' => [0, 1000000, 'number of eCheck payments', 'integer' => true, 'optional' => true], 'achRate' => [0, 100, 'eCheck rate %', 'optional' => true], 'achFixed' => [0, 1e4, 'fixed fee per eCheck $', 'optional' => true],
    'monthlyFee' => [0, 1e7, 'monthly platform fee $', 'optional' => true], 'shift' => [0, 100, 'share of card volume moved to eCheck %', 'optional' => true]],
  'compute' => function (array $v): array {
    $fees = function ($shift = 0) use ($v) {
      $moved = ($v['cardVolume'] ?: 0) * $shift / 100; $movedCount = ($v['cardCount'] ?: 0) * $shift / 100;
      $cardVol = ($v['cardVolume'] ?: 0) - $moved; $cardCount = ($v['cardCount'] ?: 0) - $movedCount;
      $achVol = ($v['achVolume'] ?: 0) + $moved; $achCount = ($v['achCount'] ?: 0) + $movedCount;
      $card = $cardVol * ($v['cardRate'] ?: 0) / 100 + $cardCount * ($v['cardFixed'] ?: 0);
      $ach = $achVol * ($v['achRate'] ?: 0) / 100 + $achCount * ($v['achFixed'] ?: 0);
      $platform = $v['monthlyFee'] ?: 0; $total = $card + $ach + $platform; $volume = $cardVol + $achVol;
      return ['card' => $card, 'ach' => $ach, 'platform' => $platform, 'total' => $total, 'annual' => $total * 12, 'volume' => $volume, 'effective' => $volume > 0 ? $total / $volume * 100 : null];
    };
    if ($v['cardVolume'] === null || $v['cardCount'] === null || $v['cardRate'] === null) return ['empty' => 'Enter your card volume, number of card payments, and card rate to see your fees.'];
    $now = $fees(); $shift = $v['shift'] ?: 0; $alt = $shift > 0 ? $fees($shift) : null;
    $rows = [['Card fees', vp_money2($now['card'])], ['eCheck fees', vp_money2($now['ach'])], ['Platform fee', vp_money2($now['platform'])], ['Total per month', vp_money2($now['total'])], ['Total per year', vp_money0($now['annual'])]];
    return [
      'headline' => ['icon' => 'receipt-2', 'label' => 'Processing and platform cost per month', 'value' => vp_money2($now['total'])],
      'tiles' => [['calendar-check', 'Per year', vp_money0($now['annual']), 'At the same monthly volume'], ['percentage', 'Effective rate', $now['effective'] === null ? 'Not available' : vp_pctfmt($now['effective']), 'Total cost as a share of money collected'], ['cash', 'Card fees vs platform fee', $now['platform'] > 0 ? vp_numfmt($now['card'] / $now['platform'], 1) . '×' : 'No platform fee', 'How many times the subscription the card fees cost'], ['trending-up', 'Saving from the eCheck shift', $alt ? vp_money2($now['total'] - $alt['total']) : 'Set a shift', $alt ? 'Per month if ' . vp_numfmt($shift) . '% of card volume moves to eCheck' : 'Enter a share to test it']],
      'table' => ['caption' => 'Monthly cost breakdown', 'head' => ['Item', 'Amount'], 'rows' => $alt ? array_merge($rows, [['Total with ' . vp_numfmt($shift) . '% shifted', vp_money2($alt['total'])]]) : $rows],
      'formula' => 'Card fees = card volume × card rate + number of card payments × fixed fee. eCheck fees use the same formula with eCheck figures. Effective rate = total cost ÷ total volume × 100. A shift moves that share of card volume and card payments to eCheck pricing.',
      'summary' => array_merge(['Card fees ' . vp_money2($now['card']) . ', eCheck fees ' . vp_money2($now['ach']) . ', platform ' . vp_money2($now['platform']), 'Total ' . vp_money2($now['total']) . ' a month, ' . vp_money0($now['annual']) . ' a year'], $alt ? ['With ' . vp_numfmt($shift) . '% moved to eCheck: ' . vp_money2($alt['total']) . ' a month'] : []),
      'results' => ['now' => $now, 'alt' => $alt],
    ];
  }];
