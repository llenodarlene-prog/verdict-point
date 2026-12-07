// Florida MMI timeline calculator, s. 440.15, Florida Statutes (2026), read 2026-12-07. Temporary benefits stop at
// maximum medical improvement or after 104 weeks, whichever is earlier (s. 440.15(2)(a), (4)(e)). Impairment income
// benefits begin the day after MMI or the end of temporary benefits, whichever is earlier (s. 440.15(3)(c)), and run
// for weeks set by the rating under s. 440.15(3)(g), paid at 75% of the average weekly TTD benefit.
export const RULES_VERSION = 's. 440.02(12) and s. 440.15, Florida Statutes (2026), reviewed 2026-12-07';
const money = n => n.toLocaleString('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 2 });
const parse = iso => { const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso || ''); return m ? Date.UTC(+m[1], +m[2] - 1, +m[3]) : null; };
const fmt = t => new Date(t).toLocaleDateString('en-US', { timeZone: 'UTC', dateStyle: 'long' });
const DAY = 864e5;
export function iibWeeks(r) { let w = 0; for (let p = 1; p <= Math.floor(r); p++) w += p <= 10 ? 2 : p <= 15 ? 3 : p <= 20 ? 4 : 6; return w; }
export function compute(v = {}) {
  const start = parse(v.start), mmi = parse(v.mmi);
  if (start === null) return { empty: 'Enter the date temporary benefits began to see the MMI timeline.' };
  const cap = start + 104 * 7 * DAY;
  const tempEnd = mmi !== null && mmi < cap ? mmi : cap; const capFirst = !(mmi !== null && mmi < cap);
  const tempWeeks = Math.max(0, (tempEnd - start) / DAY / 7);
  const iibStart = tempEnd + DAY;
  const rating = v.rating > 0 ? Math.min(100, Math.floor(v.rating)) : 0;
  const weeks = iibWeeks(rating);
  const ttd = v.aww > 0 ? Math.min(v.aww * 0.6667, v.maxRate > 0 ? v.maxRate : Infinity) : 0;
  const weekly = ttd * 0.75, total = weekly * weeks;
  const iibEnd = weeks ? iibStart + (weeks * 7 - 1) * DAY : null;
  const rows = [['Temporary benefits began', 'Your entry', fmt(start)], ['104-week limit reached', 's. 440.15(2)(a), (4)(e)', fmt(cap)], ['Date of MMI', 's. 440.02(12)', mmi !== null ? fmt(mmi) : 'Not entered'], ['Temporary benefits end', capFirst ? '104 weeks came first' : 'MMI came first', fmt(tempEnd)], ['Weeks of temporary benefits', 'Start to end', tempWeeks.toFixed(1)], ['Impairment benefits begin', 's. 440.15(3)(c)', fmt(iibStart)]];
  if (rating) rows.push(['Impairment rating', 'From the certifying doctor', `${rating}%`], ['Weeks of impairment benefits', 's. 440.15(3)(g) schedule', String(weeks)], ['Impairment benefits end', 'Start + weeks', fmt(iibEnd)]);
  if (weekly) rows.push(['Weekly impairment benefit', '75% of the TTD rate (66.67% of AWW)', money(weekly)], ['Total impairment benefits', 'Weekly × weeks', money(total)]);
  return { headline: { icon: 'calendar-check', label: 'Impairment benefits begin', value: fmt(iibStart) },
    tiles: [['calendar-x', 'Temporary benefits end', fmt(tempEnd), capFirst ? '104-week limit' : 'At MMI'], ['hourglass', 'Weeks of temporary benefits', tempWeeks.toFixed(1), 'Of 104 allowed'], ...(rating ? [['list-details', 'Impairment weeks', String(weeks), `${rating}% rating`]] : []), ...(weekly ? [['cash', 'Total impairment benefits', money(total), money(weekly) + ' a week']] : [])],
    notes: ['Impairment benefits are cut by 50% for each week you earn at least your average weekly wage (s. 440.15(3)(c)). This estimate does not apply that cut.', 'Only the certifying doctor can assign the impairment rating.'],
    formula: 'Temporary benefits end at MMI or after 104 weeks, whichever is earlier. Impairment benefits start the next day.',
    table: { caption: 'Your Florida MMI timeline', head: ['Step', 'Basis', 'Result'], rows }, summary: rows.map(r => `${r[0]}: ${r[2]}`) };
}
export const EXAMPLE = { start: '2025-02-03', mmi: '2026-01-12', rating: '12', aww: '900', maxRate: '1358' };
