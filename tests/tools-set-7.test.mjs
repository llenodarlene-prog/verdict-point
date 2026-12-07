import test from 'node:test';
import assert from 'node:assert/strict';
const C = '../src/scripts/calculators/';
const m = async n => import(`${C}${n}-core.js`);
test('statute of limitations: Florida periods and leap day', async () => {
  const { compute, addYears } = await m('statute-of-limitations');
  assert.equal(compute({ claim: 'negligence', accrual: '2025-03-14', today: '2026-12-07' }).headline.value, 'March 14, 2027');
  assert.equal(compute({ claim: 'written', accrual: '2025-03-14' }).headline.value, 'March 14, 2030');
  assert.equal(compute({ claim: 'judgment', accrual: '2025-03-14' }).headline.value, 'March 14, 2045');
  assert.deepEqual(addYears('2024-02-29', 2), [2026, 2, 28]);
  assert.ok(compute({ claim: 'negligence' }).empty);
});
test('MMI: earlier of MMI or 104 weeks, IIB schedule', async () => {
  const { compute, iibWeeks } = await m('mmi');
  assert.equal(iibWeeks(12), 26);
  assert.equal(iibWeeks(22), 20 + 15 + 20 + 12);
  assert.equal(compute({ start: '2025-02-03', mmi: '2026-01-12', rating: 12, aww: 900, maxRate: 1358 }).headline.value, 'January 13, 2026');
  assert.equal(compute({ start: '2025-02-03' }).headline.value, 'February 2, 2027');
});
test('document review cost', async () => {
  const { compute } = await m('doc-review');
  assert.equal(compute({ docs: 120000, cull: 40, speed: 50, rate: 65, qcPct: 10, qcRate: 150, reviewers: 6, hoursPerDay: 8 }).headline.value, '$115,200');
});
test('contract review cost and lowest option', async () => {
  const { compute } = await m('contract-review-cost');
  const r = compute({ contracts: 40, hours: 2.5, rate: 350, flatFee: 650, timeSaved: 30, toolCost: 2000 });
  assert.equal(r.headline.value, '$35,000');
  assert.equal(r.table.rows.at(-1)[2], 'Flat fee per contract');
});
test('legal AI savings', async () => {
  const { compute } = await m('legal-ai-savings');
  assert.equal(compute({ users: 10, hoursSaved: 3, value: 150, adoption: 70, weeks: 48, seatCost: 100, setup: 2500 }).headline.value, '$136,700');
});
test('case brief arranges only user text', async () => {
  const { compute } = await m('case-brief');
  const r = compute({ caseName: 'A v. B', issue: 'Q?', holding: 'Yes.' });
  assert.equal(r.headline.value, 'A v. B');
  assert.deepEqual(r.table.rows.map(x => x[0]), ['Issue', 'Holding']);
  assert.ok(compute({}).empty);
});
