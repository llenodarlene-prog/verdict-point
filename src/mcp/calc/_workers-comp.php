<?php
// Shared ports from src/scripts/calculators/ppd-core.js, used by the impairment and workers comp calculators.
declare(strict_types=1);
const VP_GA_MAX = 800, VP_GA_MIN = 50, VP_FL_MIN = 20, VP_FL_MAX = [2025 => 1295, 2026 => 1358];
const VP_TX_RATES = [2027 => ['label' => 'Oct 1, 2026 to Sep 30, 2027', 'iibMax' => 920, 'iibMin' => 197, 'tibMax' => 1314, 'tibMin' => 197], 2026 => ['label' => 'Oct 1, 2025 to Sep 30, 2026', 'iibMax' => 890, 'iibMin' => 191, 'tibMax' => 1271, 'tibMin' => 191], 2025 => ['label' => 'Oct 1, 2024 to Sep 30, 2025', 'iibMax' => 853, 'iibMin' => 183, 'tibMax' => 1219, 'tibMin' => 183]];
function vp_round2($n): float { return vp_round($n * 100) / 100; }
function vp_year($y): int { $n = is_string($y) ? vp_js_number($y) : (float) ($y ?? 0); return is_nan($n) || !$n ? 2026 : (int) $n; }
function vp_fl_ttd($aww, int $year): ?float { $max = VP_FL_MAX[$year] ?? null; if (!vp_pos($aww) || !$max) return null; if ($aww < VP_FL_MIN) return vp_round2($aww); return vp_round2(max(VP_FL_MIN, min($aww * 0.6667, $max))); }
function vp_ga_weekly($aww): ?float { if (!vp_pos($aww)) return null; if ($aww < VP_GA_MIN) return vp_round2($aww); return vp_round2(min(VP_GA_MAX, max(VP_GA_MIN, $aww * 2 / 3))); }
function vp_tx_rates($key): array { return is_string($key) && ctype_digit($key) && isset(VP_TX_RATES[(int) $key]) ? VP_TX_RATES[(int) $key] : VP_TX_RATES[2027]; }
