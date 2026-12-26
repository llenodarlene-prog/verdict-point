<?php
// Port of src/scripts/calculators/judgment-interest-core.js, as tests/support/mcp-adapters.mjs (judgmentInterest) calls it
return ['id' => 'post-judgment-interest-calculator', 'core' => 'adapter:judgmentInterest', 'name' => 'Post-Judgment Interest Calculator', 'url' => '/tools/post-judgment-interest-calculator/',
  'summary' => 'federal post-judgment interest under 28 U.S.C. 1961, daily from the judgment date to payment and compounded annually, at the rate you enter',
  'inputs' => ['principal' => [0.01, 1e12, 'judgment amount $'], 'rate' => [0, 25, '28 U.S.C. 1961 rate %'], 'judgmentDate' => [null, null, 'date the judgment was entered, 1990 to 2100', 'type' => 'date'],
    'paymentDate' => [null, null, 'payment date', 'type' => 'date'], 'basis' => [null, null, 'day-count basis (default 365)', 'choices' => ['365', 'actual'], 'optional' => true]],
  'compute' => function (array $v): array {
    $start = vp_dl_parse($v['judgmentDate']); $end = vp_dl_parse($v['paymentDate']);
    if (!(vp_num($v['principal']) && $v['principal'] >= 0.01) || !vp_num($v['rate']) || $start === null || $end === null) return ['empty' => 'Enter the judgment amount, the 28 U.S.C. 1961 rate, the judgment date, and the payment date.'];
    if ($end < $start) return ['empty' => 'The payment date must be on or after the judgment date.'];
    $actual = $v['basis'] === 'actual';
    $anniv = function (int $s, int $years): int {
      $t = $s * 86400; $y = (int) gmdate('Y', $t) + $years; $m = (int) gmdate('n', $t); $d = (int) gmdate('j', $t);
      return vp_dl_daynum($y, $m - 1, min($d, (int) gmdate("t", gmmktime(0, 0, 0, $m, 1, $y))));
    };
    $rate = $v['rate'] / 100;
    $balance = vp_round($v['principal'] * 100); $principalCents = $balance;
    $periods = []; $ps = $start; $year = 0; $lastDaily = null;
    while ($ps < $end) {
      $next = $anniv($start, $year + 1); $pe = min($next, $end); $days = $pe - $ps;
      $yl = $actual ? $next - $anniv($start, $year) : 365;
      $int = $balance * $rate * $days / $yl;
      $periods[] = ['year' => $year + 1, 'start' => vp_dl_iso($ps), 'end' => vp_dl_iso($pe), 'days' => $days, 'yearLength' => $yl, 'opening' => vp_round($balance) / 100, 'interest' => vp_round($int) / 100, 'compounded' => $pe === $next];
      $lastDaily = $balance * $rate / $yl;
      $balance += $int; $ps = $pe; $year++;
    }
    return ['days' => max(0, $end - $start), 'periods' => $periods, 'principal' => $principalCents / 100, 'interest' => vp_round($balance - $principalCents) / 100, 'total' => vp_round($balance) / 100,
      'dailyInterest' => $lastDaily !== null ? vp_round($lastDaily) / 100 : vp_round($principalCents * $rate / 365) / 100];
  }];
