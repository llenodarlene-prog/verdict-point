import test from 'node:test';
import assert from 'node:assert/strict';
const m = id => import(`../src/scripts/calculators/${id}-core.js`);
test('overtime: federal and California', async () => {
  const { compute, california } = await m('overtime');
  assert.equal(compute({ rate: 24, week: 48 }).headline.value, '$288.00');
  assert.equal(compute({ rate: 24, week: 38 }).headline.value, '$0.00');
  assert.deepEqual(california([10, 8, 13, 8, 8]), { reg: 40, ot: 6, dt: 1 });
  assert.deepEqual(california([9, 9, 9, 9, 9, 9, 10]), { reg: 40, ot: 22, dt: 2 });
  assert.ok(compute({ rate: 20 }).empty);
});
test('garnishment: federal limits', async () => {
  const { compute } = await m('garnishment');
  assert.equal(compute({ disposable: 600, period: 'weekly', debt: 'ordinary' }).headline.value, '$150.00');
  assert.equal(compute({ disposable: 250, period: 'weekly', debt: 'ordinary' }).headline.value, '$32.50');
  assert.equal(compute({ disposable: 200, period: 'weekly', debt: 'ordinary' }).headline.value, '$0.00');
  assert.equal(compute({ disposable: 1000, period: 'monthly', debt: 'ordinary' }).headline.value, '$57.50');
  assert.equal(compute({ disposable: 1000, debt: 'support', family: true }).headline.value, '$500.00');
  assert.equal(compute({ disposable: 1000, debt: 'support', arrears: true }).headline.value, '$650.00');
  assert.equal(compute({ disposable: 1000, debt: 'student' }).headline.value, '$150.00');
});
test('severance: formula, min, cap, PTO', async () => {
  const { compute } = await m('severance');
  assert.equal(compute({ salary: 85000, years: 6.5, weeks: 2, minWeeks: 4, maxWeeks: 26, pto: 40 }).headline.value, '$22,885');
  assert.equal(compute({ salary: 52000, years: 1, weeks: 1, minWeeks: 4 }).headline.value, '$4,000');
  assert.equal(compute({ salary: 52000, years: 30, weeks: 2, maxWeeks: 26 }).headline.value, '$26,000');
});
test('LLC name generator adds ending and flags bank', async () => {
  const { compute } = await m('llc-name');
  const r = compute({ keywords: 'maple, bank', industry: 'consulting', ending: 'L.L.C.' });
  assert.ok(r.table.rows.every(x => x[0].endsWith(', L.L.C.')));
  assert.ok(r.table.rows.some(x => x[1].includes('18-102(5)')));
  assert.ok(compute({}).empty);
});
test('prejudgment interest', async () => {
  const { compute } = await m('prejudgment');
  assert.equal(compute({ principal: 50000, rate: 9, method: 'simple', start: '2024-03-01', end: '2026-12-01' }).headline.value, '$12,390.41');
  assert.equal(compute({ principal: 10000, rate: 10, method: 'compound', start: '2024-01-01', end: '2025-12-31' }).headline.value, '$2,100.00');
  assert.ok(compute({ principal: 1, rate: 1, start: '2026-01-02', end: '2026-01-01' }).empty);
});
test('pain and suffering methods', async () => {
  const { compute } = await m('pain-suffering');
  assert.equal(compute({ medical: 18000, wages: 6000, low: 1.5, high: 3 }).headline.value, '$36,000 to $72,000');
  assert.equal(compute({ daily: 150, days: 120 }).headline.value, '$18,000');
  assert.ok(compute({ medical: 1000 }).empty);
});
