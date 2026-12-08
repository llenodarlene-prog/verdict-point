// Lawyer and paralegal salary comparison. Figures are BLS Occupational Outlook Handbook data for May 2025 (lawyers,
// page modified 2026-08-27; paralegals, modified 2026-11-30), read 2026-12-08. Only figures shown on those pages are used.
export const RULES_VERSION = 'BLS Occupational Outlook Handbook, May 2025 wage data, reviewed 2026-12-08';
export const DATA = {
  lawyer: { label: 'Lawyers', p10: 78360, median: 159670, p90: 351600, jobs: 863700, industries: [['Federal government', 178380], ['Legal services', 157870], ['Local government, excluding education and hospitals', 131390], ['State government, excluding education and hospitals', 115330]] },
  paralegal: { label: 'Paralegals and legal assistants', p10: 44740, median: 62890, p90: 101500, jobs: 404900, industries: [['Federal government, excluding postal service', 81470], ['Finance and insurance', 80120], ['Local government, excluding education and hospitals', 63370], ['Legal services', 61770], ['State government, excluding education and hospitals', 59320]] }
};
export const ALL_MEDIAN = 50980;
const money = n => n.toLocaleString('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
const pct = (a, b) => `${a >= b ? '+' : '−'}${Math.abs((a - b) / b * 100).toFixed(1)}%`;
export function compute(v = {}) {
  const d = DATA[v.role] || DATA.lawyer;
  if (!(v.salary > 0)) return { empty: 'Enter your annual salary to compare it with the national figures.' };
  const band = v.salary < d.p10 ? 'Below the 10th percentile' : v.salary > d.p90 ? 'Above the 90th percentile' : v.salary >= d.median ? 'Between the median and the 90th percentile' : 'Between the 10th percentile and the median';
  const ind = d.industries.find(([n]) => n === v.industry);
  const rows = [['Your salary', 'Your entry', money(v.salary)], [`${d.label}: 10th percentile`, 'BLS, May 2025', money(d.p10)], [`${d.label}: median`, 'BLS, May 2025', money(d.median)], [`${d.label}: 90th percentile`, 'BLS, May 2025', money(d.p90)], ['Your salary vs the median', 'Difference', pct(v.salary, d.median)]];
  if (ind) rows.push([`Median in ${ind[0]}`, 'BLS, May 2025', money(ind[1])], ['Your salary vs that industry median', 'Difference', pct(v.salary, ind[1])]);
  rows.push(['All U.S. occupations: median', 'BLS, May 2025', money(ALL_MEDIAN)]);
  return { headline: { icon: 'chart-bar', label: `Your salary vs the ${d.label.toLowerCase()} median`, value: pct(v.salary, d.median) },
    tiles: [['scale', 'Where you fall', band, 'National pay range'], ['cash', 'National median', money(d.median), d.label], ...(ind ? [['briefcase', 'Industry median', money(ind[1]), ind[0]]] : [])],
    notes: ['These are national figures. Pay varies widely by state, city, firm size, and experience, which this comparison does not adjust for.'],
    formula: 'Difference = (your salary − benchmark) ÷ benchmark.',
    table: { caption: 'How your salary compares', head: ['Benchmark', 'Source', 'Value'], rows }, summary: rows.map(r => `${r[0]}: ${r[2]}`) };
}
export const EXAMPLE = { role: 'lawyer', salary: '145000', industry: 'Legal services' };
