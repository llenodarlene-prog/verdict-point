<?php
// Port of src/scripts/calculators/lsat-score-core.js
$LSAT_BELOW = [180 => 99.85, 179 => 99.74, 178 => 99.57, 177 => 99.34, 176 => 99.08, 175 => 98.72, 174 => 98.24, 173 => 97.59, 172 => 96.72, 171 => 95.77, 170 => 94.48, 169 => 93.03, 168 => 91.36, 167 => 89.53, 166 => 87.49, 165 => 85.17, 164 => 82.75, 163 => 80.05, 162 => 77.2, 161 => 74.22, 160 => 71.06, 159 => 67.93, 158 => 64.48, 157 => 61.04, 156 => 57.62, 155 => 54.03, 154 => 50.43, 153 => 46.93, 152 => 43.37, 151 => 39.81, 150 => 36.56, 149 => 33.24, 148 => 30.07, 147 => 27.06, 146 => 24.2, 145 => 21.48, 144 => 19.04, 143 => 16.73, 142 => 14.61, 141 => 12.66, 140 => 11.0, 139 => 9.44, 138 => 8.05, 137 => 6.89, 136 => 5.86, 135 => 4.96, 134 => 4.22, 133 => 3.57, 132 => 3.02, 131 => 2.54, 130 => 2.17, 129 => 1.85, 128 => 1.58, 127 => 1.37, 126 => 1.2, 125 => 1.04, 124 => 0.93, 123 => 0.83, 122 => 0.76, 121 => 0.66, 120 => 0.0];
return ['id' => 'lsat-score-calculator', 'core' => 'lsat-score', 'name' => 'LSAT Score Calculator', 'url' => '/tools/lsat-score-calculator/',
  'summary' => 'LSAT percentile for a scaled score, the score needed for a target percentile, or a raw score converted with your table',
  'inputs' => ['score' => [120, 180, 'scaled score', 'integer' => true, 'optional' => true], 'target' => [0, 100, 'target percentile', 'optional' => true], 'raw' => [0, 150, 'raw score', 'integer' => true, 'optional' => true],
    'conversion' => [null, null, 'conversion table, one "raw, scaled" pair per line', 'type' => 'text', 'max_length' => 3000, 'optional' => true, 'sample' => ["56, 170\n55, 169\n54, 168", "60: 175\n59 = 174", "70, 180\n80, 190", "bad line", "40,155\n41,156\n42,157\n43,158\n44,159\n45,160"]]],
  'compute' => function (array $v) use ($LSAT_BELOW): array {
    $pct = fn($x) => vp_fixed($x, 2) . '%';
    $percentileFor = fn($s) => is_int($s) && $s >= 120 && $s <= 180 ? $LSAT_BELOW[$s] : null;
    $scoreFor = function ($t) use ($LSAT_BELOW) { if (!(vp_num($t) && $t >= 0 && $t <= 100)) return null; for ($s = 120; $s <= 180; $s++) if ($LSAT_BELOW[$s] >= $t) return $s; return null; };
    $score = is_float($v['score']) && floor($v['score']) == $v['score'] ? (int) $v['score'] : $v['score'];
    $raw = is_float($v['raw']) && floor($v['raw']) == $v['raw'] ? (int) $v['raw'] : $v['raw'];
    $target = $v['target']; $conversion = $v['conversion'];
    $tiles = []; $rows = []; $summary = []; $headline = null;
    $scaled = is_int($score) ? $score : null; $source = 'entered';
    if ($raw !== null && $conversion) {
      $map = []; $errors = [];
      $lines = array_slice(array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $conversion)), fn($l) => $l !== '')), 0, 120);
      foreach ($lines as $i => $line) {
        if (!preg_match('/^(\d{1,3})\s*[:=,\t -]+\s*(\d{3})$/', $line, $m)) { $errors[] = 'Line ' . ($i + 1) . ': use "raw score, scaled score", for example "56, 170".'; continue; }
        $rs = (int) $m[1]; $sc = (int) $m[2];
        if ($sc < 120 || $sc > 180) { $errors[] = 'Line ' . ($i + 1) . ': scaled scores run from 120 to 180.'; continue; }
        $map[$rs] = $sc;
      }
      if ($errors) return ['empty' => $errors[0]];
      if (!is_int($raw) || !array_key_exists($raw, $map)) return ['empty' => 'Your conversion table has no row for a raw score of ' . vp_str($raw) . '. Add that row from your practice test.'];
      $scaled = $map[$raw]; $source = 'your table';
      $tiles[] = ['table', 'Raw score', vp_str($raw), 'Converted with the table you entered'];
    }
    if ($scaled !== null) {
      $p = $percentileFor($scaled);
      if ($p === null) return ['empty' => 'Enter a scaled score from 120 to 180.'];
      $headline = ['icon' => 'chart-bar', 'label' => "Percentile for $scaled", 'value' => $pct($p)];
      array_push($tiles, ['chart-bar', 'Scaled score', (string) $scaled, $source === 'entered' ? 'Entered score' : 'From your conversion table'], ['users', 'Scores below', $pct($p), 'Share of 2023-2026 scores lower than this'], ['trending-up', 'Scores at or above', $pct(100 - $p), 'Includes test takers with the same score']);
      array_push($summary, "Scaled score: $scaled", 'Percent of scores below: ' . $pct($p));
    }
    if ($target !== null) {
      $s = $scoreFor($target); $value = $s === null ? 'Above the table' : (string) $s; $t = vp_str($target);
      $tiles[] = ['trending-up', "Score for {$t}th percentile", $value, $s === null ? 'No score in the table reaches this percentile' : "Lowest score with at least $t% of scores below (" . $pct($LSAT_BELOW[$s]) . ')'];
      if (!$headline) $headline = ['icon' => 'trending-up', 'label' => "Score needed for the {$t}th percentile", 'value' => $value];
      $summary[] = "Score for {$t}th percentile: $value";
    }
    if (!$headline) return ['empty' => 'Enter a scaled score, a target percentile, or a raw score with your conversion table.'];
    $focus = $scaled ?? $scoreFor($target) ?? 180;
    for ($s = min(180, $focus + 3); $s >= max(120, $focus - 3); $s--) $rows[] = [(string) $s, $pct($LSAT_BELOW[$s]), $s === $focus ? 'Your score' : ''];
    return ['headline' => $headline, 'tiles' => $tiles, 'rows' => $rows, 'summary' => $summary,
      'formula' => 'Percentile = share of LSAT scores in the 2023-2024 to 2025-2026 testing years that were lower than the scaled score (LSAC).',
      'table' => ['caption' => 'Nearby scores in the LSAC percentile table', 'head' => ['Scaled score', 'Percent below', ''], 'rows' => $rows]];
  }];
