// Document review cost estimator. Pure arithmetic on the user's own figures: documents left after culling, divided by
// review speed, gives first-pass hours; a second-level (QC) share adds hours at a higher rate.
export const RULES_VERSION = '2026-12-07';
const money = n => n.toLocaleString('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
const num = n => Math.round(n).toLocaleString('en-US');
export function compute(v = {}) {
  if (!(v.docs > 0) || !(v.speed > 0) || !(v.rate > 0)) return { empty: 'Enter the number of documents, documents reviewed per hour, and the hourly rate.' };
  const cull = (v.cull > 0 ? Math.min(100, v.cull) : 0) / 100, qc = (v.qcPct > 0 ? Math.min(100, v.qcPct) : 0) / 100;
  const left = v.docs * (1 - cull), hours = left / v.speed, firstCost = hours * v.rate;
  const qcHours = hours * qc, qcRate = v.qcRate > 0 ? v.qcRate : v.rate, qcCost = qcHours * qcRate;
  const reviewers = v.reviewers > 0 ? Math.floor(v.reviewers) : 1, hpd = v.hoursPerDay > 0 ? v.hoursPerDay : 8;
  const days = (hours + qcHours) / (reviewers * hpd), total = firstCost + qcCost;
  const rows = [['Documents after culling', `${num(v.docs)} less ${Math.round(cull * 100)}%`, num(left)], ['First-pass review hours', `${num(left)} ÷ ${v.speed} per hour`, hours.toFixed(1)], ['First-pass cost', `Hours × ${money(v.rate)}`, money(firstCost)], ['Quality-control hours', `${Math.round(qc * 100)}% of first-pass hours`, qcHours.toFixed(1)], ['Quality-control cost', `Hours × ${money(qcRate)}`, money(qcCost)], ['Total review cost', 'First pass + quality control', money(total)], ['Working days', `${reviewers} reviewer(s) × ${hpd} hours a day`, days.toFixed(1)]];
  return { headline: { icon: 'report-money', label: 'Estimated review cost', value: money(total) },
    tiles: [['search', 'Documents to review', num(left), 'After culling'], ['clock-hour-4', 'Review hours', (hours + qcHours).toFixed(1), 'Including quality control'], ['calendar-event', 'Working days', days.toFixed(1), `${reviewers} reviewer(s)`], ['coin', 'Cost per document', money(total / left), 'After culling']],
    notes: ['Review speed varies with document type, language, and how complex the issues are. Run a sample batch to measure your real pace.'],
    formula: 'Cost = (documents after culling ÷ docs per hour) × rate, plus quality-control hours × QC rate.',
    table: { caption: 'How the estimate is built', head: ['Item', 'Basis', 'Result'], rows }, summary: rows.map(r => `${r[0]}: ${r[2]}`) };
}
export const EXAMPLE = { docs: '120000', cull: '40', speed: '50', rate: '65', qcPct: '10', qcRate: '150', reviewers: '6', hoursPerDay: '8' };
