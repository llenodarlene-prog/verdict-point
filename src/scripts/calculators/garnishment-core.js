// Wage garnishment calculator. Federal limits from DOL Fact Sheet #30 (Title III, Consumer Credit Protection Act):
// ordinary garnishment is the lesser of 25% of disposable earnings or disposable earnings above 30 × the federal minimum
// wage ($7.25), i.e. $217.50 weekly, $435.00 biweekly, $471.25 semimonthly, $942.50 monthly. Support orders: up to 50% if
// supporting another spouse or child, 60% if not, plus 5% if more than 12 weeks in arrears. Federal student loans: up to 15%.
export const RULES_VERSION = 'DOL WHD Fact Sheet #30 (Dec 2024); federal minimum wage $7.25; reviewed 2026-12-16';
export const FLOOR = Object.freeze({ weekly: 217.5, biweekly: 435, semimonthly: 471.25, monthly: 942.5 });
const LABEL = { weekly: 'weekly', biweekly: 'every two weeks', semimonthly: 'twice a month', monthly: 'monthly' };
const money = n => n.toLocaleString('en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: 2, maximumFractionDigits: 2 });
export function limit(v) {
  const d = v.disposable, p = FLOOR[v.period] ? v.period : 'weekly';
  if (v.debt === 'support') { const pct = (v.family ? 50 : 60) + (v.arrears ? 5 : 0); return { max: d * pct / 100, how: `${pct}% of disposable earnings for a support order`, pct }; }
  if (v.debt === 'student') return { max: d * 0.15, how: '15% of disposable earnings for defaulted federal student loans', pct: 15 };
  const a = d * 0.25, b = Math.max(0, d - FLOOR[p]);
  return { max: Math.min(a, b), how: a <= b ? '25% of disposable earnings' : `Disposable earnings above ${money(FLOOR[p])} (30 × $7.25, ${LABEL[p]})`, a, b, p };
}
export function compute(v = {}) {
  if (!(v.disposable > 0)) return { empty: 'Enter your disposable earnings for one pay period.' };
  const r = limit(v);
  const rows = [['Disposable earnings', 'Your entry', money(v.disposable)]];
  if (r.a !== undefined) rows.push(['25% of disposable earnings', 'Test 1', money(r.a)], [`Earnings above ${money(FLOOR[r.p])}`, 'Test 2', money(r.b)]);
  rows.push(['Federal maximum garnishment', r.how, money(r.max)], ['Left after garnishment', '', money(v.disposable - r.max)]);
  return { headline: { icon: 'wallet', label: 'Most that can be garnished this pay period (federal limit)', value: money(r.max) },
    tiles: [['cash', 'Take-home after garnishment', money(v.disposable - r.max), 'Of your disposable earnings'], ['scale', 'Limit applied', r.how, 'Federal rule']],
    notes: ['Many states set lower limits or protect more income. The lower state limit applies.', 'These limits do not apply to some bankruptcy court orders or to state or federal tax debts.'],
    formula: 'Ordinary debts: the lesser of 25% of disposable earnings or disposable earnings minus 30 × $7.25 for the pay period.',
    table: { caption: 'Garnishment limit', head: ['Item', 'Rule', 'Amount'], rows }, summary: rows.map(x => `${x[0]}: ${x[2]}`) };
}
export const EXAMPLE = { disposable: '600', period: 'weekly', debt: 'ordinary', family: false, arrears: false };
