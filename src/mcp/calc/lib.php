<?php
// JavaScript-compatible helpers for the PHP calculator ports. Each mirrors one browser formatting or math call,
// so tests/mcp-calculators.test.mjs can require identical output from both versions.
declare(strict_types=1);

// v.x > 0 in JavaScript: false for missing values.
function vp_pos($x): bool { return is_int($x) || is_float($x) ? $x > 0 : false; }
function vp_num($x): bool { return is_int($x) || is_float($x); }

// Math.round: halves round toward +Infinity.
function vp_round(float $x): float { return floor($x + 0.5); }

// String(n) for a JavaScript number.
function vp_str($n): string {
    if (is_bool($n)) return $n ? 'true' : 'false';
    if (is_int($n)) return (string) $n;
    if (is_nan($n)) return 'NaN';
    if (is_infinite($n)) return $n > 0 ? 'Infinity' : '-Infinity';
    if ($n == floor($n) && abs($n) < 1e21) return sprintf('%.0F', $n) === '-0' ? '0' : sprintf('%.0F', $n);
    $s = (string) $n;
    if (stripos($s, 'e') !== false) {
        [$m, $e] = explode('E', strtoupper($s));
        return rtrim(rtrim($m, '0'), '.') . 'e' . ((int) $e >= 0 ? '+' : '') . (int) $e;
    }
    return $s;
}

// Rounds a plain decimal digit string ("123.4567") half-up to $d places.
function vp_round_digits(string $exact, int $d): string {
    [$int, $frac] = array_pad(explode('.', $exact), 2, '');
    $frac = str_pad($frac, $d + 1, '0');
    $keep = $int . substr($frac, 0, $d);
    if ($frac[$d] >= '5') {
        $digits = str_split($keep); $i = count($digits) - 1;
        while ($i >= 0) { if ($digits[$i] === '9') { $digits[$i] = '0'; $i--; } else { $digits[$i] = (string) ((int) $digits[$i] + 1); break; } }
        $keep = ($i < 0 ? '1' : '') . implode('', $digits);
    }
    $intPart = ltrim(substr($keep, 0, strlen($keep) - $d), '0') ?: '0';
    return $d > 0 ? $intPart . '.' . substr($keep, -$d) : $intPart;
}

// Shortest round-trip decimal form of |n| without an exponent, as JavaScript and ICU see it.
function vp_shortest(float $n): string {
    $s = var_export(abs($n), true);
    if (stripos($s, 'e') === false) return str_contains($s, '.') ? $s : "$s.0";
    [$m, $e] = explode('E', strtoupper($s)); $e = (int) $e;
    [$i, $f] = array_pad(explode('.', $m), 2, '');
    $digits = $i . $f; $point = strlen($i) + $e;
    if ($point <= 0) return '0.' . str_repeat('0', -$point) . $digits;
    if ($point >= strlen($digits)) return $digits . str_repeat('0', $point - strlen($digits)) . '.0';
    return substr($digits, 0, $point) . '.' . substr($digits, $point);
}

// Number.prototype.toFixed: rounds the exact binary value, halves up.
function vp_fixed(float $n, int $d): string {
    if (is_nan($n)) return 'NaN';
    $out = vp_round_digits(sprintf('%.53F', abs($n)), $d);
    return ($n < 0 && trim(str_replace('.', '', $out), '0') !== '' ? '-' : '') . $out;
}

// Intl en-US grouping: ICU rounds the shortest decimal form half-up.
function vp_group(float $n, int $minFrac, int $maxFrac): string {
    $r = vp_round_digits(vp_shortest($n), $maxFrac);
    [$i, $f] = array_pad(explode('.', $r), 2, '');
    $f = rtrim($f, '0');
    if (strlen($f) < $minFrac) $f = str_pad($f, $minFrac, '0');
    $i = number_format((float) $i, 0, '.', ',');
    return $f === '' ? $i : "$i.$f";
}
function vp_neg(float $n): bool { return $n < 0 || ($n == 0 && fdiv(1, $n) < 0); }

// n.toLocaleString('en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: a, maximumFractionDigits: b })
function vp_money($n, int $minFrac = 0, int $maxFrac = 0): string {
    $n = (float) $n;
    if (is_nan($n)) return 'NaN';
    if (is_infinite($n)) return ($n < 0 ? '-' : '') . '$∞';
    return (vp_neg($n) ? '-' : '') . '$' . vp_group($n, $minFrac, $maxFrac);
}
function vp_money0($n): string { return vp_money($n, 0, 0); }
function vp_money2($n): string { return vp_money($n, 2, 2); }

// n.toLocaleString('en-US')
function vp_locale($n): string {
    $n = (float) $n;
    if (is_nan($n)) return 'NaN';
    if (is_infinite($n)) return ($n < 0 ? '-' : '') . '∞';
    return (vp_neg($n) ? '-' : '') . vp_group($n, 0, 3);
}

// rows.map(r => `${r[0]}: ${r[2]}`)
function vp_summary(array $rows): array { return array_map(fn($r) => "{$r[0]}: {$r[2]}", $rows); }

// Number(text) for a JavaScript string.
function vp_js_number(string $s): float {
    $t = trim($s);
    if ($t === '') return 0.0;
    if (preg_match('/^[+-]?(\d+\.?\d*|\.\d+)(e[+-]?\d+)?$/i', $t)) return (float) $t;
    if (preg_match('/^[+-]?Infinity$/', $t)) return $t[0] === '-' ? -INF : INF;
    return NAN;
}

// Date.UTC(y, m - 1, d) for an ISO date, in milliseconds, or null.
function vp_utc_ms(?string $iso): ?float {
    if (!is_string($iso) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $iso, $m)) return null;
    return (float) gmmktime(0, 0, 0, (int) $m[2], (int) $m[3], (int) $m[1]) * 1000;
}
// toLocaleDateString('en-US', { timeZone: 'UTC', dateStyle: 'long' })
function vp_long_date(float $ms): string { return gmdate('F j, Y', (int) floor($ms / 1000)); }

// new Intl.NumberFormat('en-US', { maximumFractionDigits: d }).format(x)
function vp_numfmt($x, int $d = 1): string { $x = (float) $x; return is_nan($x) ? 'NaN' : (is_infinite($x) ? ($x < 0 ? '-∞' : '∞') : (vp_neg($x) ? '-' : '') . vp_group($x, 0, $d)); }
function vp_pctfmt($x, int $d = 2): string { return vp_numfmt($x, $d) . '%'; }
