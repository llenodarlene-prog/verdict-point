// Prejudgment interest calculator. Simple interest = principal × rate × days ÷ 365. Compound mode compounds annually on
// each full year, with simple interest for the remaining days. The rate and start date come from the user, because state
// statutes, contracts, and courts set them; this tool does not supply a rate.
export const RULES_VERSION = 'Simple and annually compounded interest on a user-entered rate, reviewed 2026-12-16';
const money = n => n.toLocaleString('en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: 2, maximumFractionDigits: 2 });
const DAY = 86400000;
export function days(start, end) {
  const s = Date.parse(`${start}T00:00:00Z`), e = Date.parse(`${end}T00:00:00Z`);
  return Number.isFinite(s) && Number.isFinite(e) ? Math.round((e - s) / DAY) : NaN;
}
export function compute(v = {}) {
  if (!(v.principal > 0) || !(v.rate > 0) || !v.start || !v.end) return { empty: 'Enter the claim amount, the annual rate, and the start and end dates.' };
  const n = days(v.start, v.end);
  if (!(n > 0)) return { empty: 'The end date must be after the start date.' };
  const r = v.rate / 100;
  let interest, formula;
  if (v.method === 'compound') {
    const years = Math.floor(n / 365), rest = n - years * 365;
    const base = v.principal * Math.pow(1 + r, years);
    interest = base * (1 + r * rest / 365) - v.principal;
    formula = `Interest = principal × (1 + rate)^${years} full years × (1 + rate × ${rest} ÷ 365) − principal.`;
  } else {
    interest = v.principal * r * n / 365;
    formula = 'Interest = principal × annual rate × days ÷ 365.';
  }
  const daily = v.principal * r / 365;
  const rows = [['Claim amount', 'Your entry', money(v.principal)], ['Annual rate', 'Your entry', `${v.rate}%`], ['Days of interest', `${v.start} to ${v.end}`, String(n)], ['Method', '', v.method === 'compound' ? 'Compounded annually' : 'Simple'], ['Prejudgment interest', '', money(interest)], ['Claim plus interest', '', money(v.principal + interest)]];
  return { headline: { icon: 'percentage', label: 'Prejudgment interest', value: money(interest) },
    tiles: [['cash', 'Claim plus interest', money(v.principal + interest), 'Before any post-judgment interest'], ['calendar-event', 'Days', String(n), `${v.start} to ${v.end}`], ['coin', 'Simple interest per day', money(daily), `${v.rate}% ÷ 365`]],
    notes: ['Whether prejudgment interest is allowed, the rate, and the start date depend on your state law, contract, or the court. Check them before you rely on this figure.', 'After judgment, a different rate usually applies. In federal court it is set by 28 U.S.C. 1961.'],
    formula, table: { caption: 'Prejudgment interest calculation', head: ['Item', 'Detail', 'Value'], rows }, summary: rows.map(r => `${r[0]}: ${r[2]}`) };
}
export const EXAMPLE = { principal: '50000', rate: '9', method: 'simple', start: '2024-03-01', end: '2026-12-01' };
