import test from 'node:test';
import assert from 'node:assert/strict';
const m = async n => import(`../src/scripts/calculators/${n}-core.js`);
test('UBE total and minimums', async () => {
  const { compute, MINIMUM, MAX_AGE } = await m('ube-score');
  assert.equal(compute({ mbe: 140, mee: 132, mpt: 135 }).headline.value, '273.2');
  assert.equal(MINIMUM['New York'], 266); assert.equal(MINIMUM.Texas, 270); assert.equal(MAX_AGE.Illinois, '4 years');
  assert.ok(compute({ mbe: 140 }).empty);
});
test('salary comparison vs BLS median', async () => {
  const { compute } = await m('lawyer-salary');
  assert.equal(compute({ role: 'lawyer', salary: 145000 }).headline.value, '−9.2%');
  assert.equal(compute({ role: 'paralegal', salary: 62890 }).headline.value, '+0.0%');
});
test('PFAS vs EPA MCL', async () => {
  const { compute } = await m('pfas');
  assert.equal(compute({ pfoa: 6.2, pfos: 3.1 }).headline.value, 'PFOA');
  assert.equal(compute({ pfoa: 4, pfos: 4 }).headline.value, 'None');
});
test('legal document generator', async () => {
  const { compute } = await m('legal-doc');
  assert.equal(compute({ doc: 'bill-of-sale', fromName: 'A', toName: 'B', price: 300 }).headline.value, 'Bill of Sale');
  assert.equal(compute({ fromName: 'A', toName: 'B' }).headline.value, 'Cease and Desist Letter');
  assert.ok(compute({}).empty);
});
