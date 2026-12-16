// Severance pay calculator. Federal law does not require severance (DOL: "There is no requirement in the Fair Labor
// Standards Act (FLSA) for severance pay"); it is set by agreement or employer policy. This applies the user's own
// weeks-per-year formula with optional minimum and maximum, and values unused PTO at base pay ÷ 2,080 hours.
export const RULES_VERSION = 'DOL severance pay guidance; user formula; reviewed 2026-12-16';
const money = n => n.toLocaleString('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
export function compute(v = {}) {
  if (!(v.salary > 0) || !(v.years > 0) || !(v.weeks > 0)) return { empty: 'Enter your annual base pay, years of service, and weeks of pay per year from your offer or policy.' };
  const weekly = v.salary / 52;
  let weeks = v.years * v.weeks;
  const raw = weeks;
  if (v.minWeeks > 0) weeks = Math.max(weeks, v.minWeeks);
  if (v.maxWeeks > 0) weeks = Math.min(weeks, v.maxWeeks);
  const sev = weeks * weekly, pto = (v.pto || 0) * v.salary / 2080, total = sev + pto;
  const rows = [['Weekly base pay', `${money(v.salary)} ÷ 52`, money(weekly)], ['Formula weeks', `${v.years} years × ${v.weeks} weeks`, `${Math.round(raw * 100) / 100}`]];
  if (weeks !== raw) rows.push(['Weeks after minimum or cap', 'Your policy', `${Math.round(weeks * 100) / 100}`]);
  rows.push(['Severance pay', '', money(sev)]);
  if (pto) rows.push(['Unused PTO payout', `${v.pto} h × ${money(v.salary / 2080)}`, money(pto)]);
  rows.push(['Estimated total', '', money(total)]);
  return { headline: { icon: 'moneybag', label: 'Estimated severance package', value: money(total) },
    tiles: [['calendar-event', 'Weeks of pay', String(Math.round(weeks * 100) / 100), `${v.weeks} per year of service`], ['cash', 'Severance pay', money(sev), 'Before taxes'], ...(pto ? [['clock-check', 'PTO payout', money(pto), `${v.pto} hours`]] : [])],
    notes: ['Federal law does not require severance. The amount comes from your offer, contract, or company policy.', 'Severance is usually taxable as wages. Read any release of claims before you sign it.'],
    formula: 'Severance = weekly base pay × (years of service × weeks per year), adjusted to any minimum or maximum.',
    table: { caption: 'Severance estimate', head: ['Item', 'Calculation', 'Amount'], rows }, summary: rows.map(r => `${r[0]}: ${r[2]}`) };
}
export const EXAMPLE = { salary: '85000', years: '6.5', weeks: '2', minWeeks: '4', maxWeeks: '26', pto: '40' };
