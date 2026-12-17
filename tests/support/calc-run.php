<?php
// Test helper: runs PHP calculator ports on JSON cases from stdin, or prints their input specs with --spec.
declare(strict_types=1);
$calcs = require __DIR__ . '/../../src/mcp/calculators.php';
if (($argv[1] ?? '') === '--spec') {
    echo json_encode(array_map(fn($c) => ['core' => $c['core'], 'url' => $c['url'], 'inputs' => $c['inputs']], $calcs), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}
$cases = json_decode((string) stream_get_contents(STDIN), true);
$out = [];
foreach ($cases as $case) {
    try { $out[] = ($calcs[$case['id']]['run'])($case['inputs']); }
    catch (Throwable $e) { $out[] = ['error' => get_class($e) . ': ' . $e->getMessage() . ' line ' . $e->getLine()]; }
}
echo json_encode($out, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
