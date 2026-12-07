// Florida statute of limitations calculator. Periods come from s. 95.11, Florida Statutes (2026), read on the Florida
// Senate site on 2026-12-07. Accrual follows s. 95.031(1): a claim accrues when its last element occurs. The deadline
// is the same calendar date N years after accrual (Feb 29 rolls to Feb 28), with no tolling applied.
export const RULES_VERSION = 's. 95.11 and s. 95.031, Florida Statutes (2026), reviewed 2026-12-07';
export const CLAIMS = {
  negligence: { years: 2, label: 'Negligence', cite: 's. 95.11(5)(a)' },
  medmal: { years: 2, label: 'Medical malpractice', cite: 's. 95.11(5)(c)', note: 'Runs from the incident or from when it was or should have been discovered. No suit may be filed more than 4 years after the incident (7 years if fraud or concealment prevented discovery), with an exception for minors.' },
  wrongfulDeath: { years: 2, label: 'Wrongful death', cite: 's. 95.11(5)(e)' },
  profmal: { years: 2, label: 'Professional malpractice (not medical)', cite: 's. 95.11(5)(b)', note: 'Runs from when the cause of action is discovered or should have been discovered.' },
  wages: { years: 2, label: 'Unpaid wages or overtime', cite: 's. 95.11(5)(d)' },
  defamation: { years: 2, label: 'Libel or slander', cite: 's. 95.11(5)(h)' },
  intentional: { years: 4, label: 'Assault, battery, false arrest, or malicious prosecution', cite: 's. 95.11(3)(n)', note: 'Some abuse-related intentional torts have different periods under other subsections of s. 95.11.' },
  products: { years: 4, label: 'Injury from a defective product', cite: 's. 95.11(3)(d)', note: 'Section 95.031(2)(b) adds a discovery rule and a repose period for products liability.' },
  property: { years: 4, label: 'Damage to personal property', cite: 's. 95.11(3)(g)' },
  fraud: { years: 4, label: 'Fraud', cite: 's. 95.11(3)(i)', note: 'Under s. 95.031(2)(a) the period runs from discovery, but no action may begin more than 12 years after the fraud.' },
  oral: { years: 4, label: 'Oral (unwritten) contract', cite: 's. 95.11(3)(j)' },
  written: { years: 5, label: 'Written contract', cite: 's. 95.11(2)(b)' },
  judgment: { years: 20, label: 'Action on a Florida court judgment', cite: 's. 95.11(1)' }
};
const parse = iso => { const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso || ''); return m ? [+m[1], +m[2], +m[3]] : null; };
const fmt = (y, m, d) => new Date(Date.UTC(y, m - 1, d)).toLocaleDateString('en-US', { timeZone: 'UTC', dateStyle: 'long' });
export function addYears(iso, n) { const p = parse(iso); if (!p) return null; let [y, m, d] = p; y += n; if (m === 2 && d === 29 && !((y % 4 === 0 && y % 100 !== 0) || y % 400 === 0)) d = 28; return [y, m, d]; }
export function compute(v = {}) {
  const c = CLAIMS[v.claim]; const p = parse(v.accrual);
  if (!c || !p) return { empty: 'Choose a claim type and enter the date the claim arose to see the Florida deadline.' };
  const [y, m, d] = addYears(v.accrual, c.years); const deadline = fmt(y, m, d);
  const today = parse(v.today) || (() => { const t = new Date(); return [t.getFullYear(), t.getMonth() + 1, t.getDate()]; })();
  const days = Math.round((Date.UTC(y, m - 1, d) - Date.UTC(today[0], today[1] - 1, today[2])) / 864e5);
  const status = days < 0 ? `Passed ${-days} days ago` : days === 0 ? 'Today' : `${days} days left`;
  const rows = [['Claim type', c.cite, c.label], ['Date the claim arose', 'Accrual under s. 95.031(1)', fmt(...p)], ['Limitation period', c.cite, `${c.years} years`], ['Deadline to file', 'Same date, ' + c.years + ' years later', deadline], ['Time remaining', 'From today', status]];
  return { headline: { icon: 'calendar-due', label: 'Last day to file (estimate)', value: deadline },
    tiles: [['hourglass', 'Limitation period', `${c.years} years`, c.cite], ['calendar-event', 'Status', status, days < 0 ? 'The period may have run' : 'Before tolling or exceptions']],
    notes: [c.note, 'Tolling, discovery rules, notice requirements, and claims against the government can change the deadline. Talk to a Florida lawyer before relying on this date.'].filter(Boolean),
    formula: `Deadline = the date the claim arose + ${c.years} years (${c.cite}). No tolling applied.`,
    table: { caption: 'How the deadline is found', head: ['Item', 'Basis', 'Result'], rows }, summary: rows.map(r => `${r[0]}: ${r[2]}`) };
}
export const EXAMPLE = { claim: 'negligence', accrual: '2025-03-14' };
