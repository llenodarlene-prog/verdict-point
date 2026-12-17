<?php
// Verdict Point calculators for the MCP server. Each file in calc/ is a line-for-line port of the browser engine in
// src/scripts/calculators/<id>-core.js and returns the same headline, tiles, notes, formula, table and summary.
// tests/mcp-calculators.test.mjs runs both versions on the same inputs and fails if any output differs.
declare(strict_types=1);
require_once __DIR__ . '/calc/lib.php';
foreach (glob(__DIR__ . '/calc/_*.php') ?: [] as $shared) require_once $shared;

$calcs = [];
foreach (glob(__DIR__ . '/calc/*.php') ?: [] as $file) {
    if (basename($file) === 'lib.php' || basename($file)[0] === '_') continue;
    $spec = require $file;
    $run = $spec['compute'];
    $keys = array_keys($spec['inputs']);
    $spec['run'] = fn(array $in): array => $run($in + array_fill_keys($keys, null));
    unset($spec['compute']);
    $calcs[$spec['id']] = $spec;
}
ksort($calcs);
return $calcs;
