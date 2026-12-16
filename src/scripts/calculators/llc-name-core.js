// LLC name generator. Builds ideas from the user's keywords, industry, and place, and adds a designator allowed under the
// Delaware LLC Act § 18-102(1) ("Limited Liability Company", "L.L.C.", or "LLC"). Flags "bank" (barred by § 18-102(5)
// except for regulated entities). Other states set their own rules; users must check name availability with their state.
export const RULES_VERSION = 'Delaware Code Title 6 § 18-102, reviewed 2026-12-16';
export const INDUSTRY = Object.freeze({ general: ['Group', 'Ventures', 'Holdings', 'Partners'], consulting: ['Consulting', 'Advisors', 'Strategy'], construction: ['Builders', 'Construction', 'Contracting'], food: ['Kitchen', 'Provisions', 'Cafe'], realestate: ['Properties', 'Realty', 'Estates'], tech: ['Labs', 'Digital', 'Systems'], health: ['Wellness', 'Health', 'Care'], retail: ['Goods', 'Supply', 'Market'], creative: ['Studio', 'Creative', 'Design'] });
export const ENDINGS = ['LLC', 'L.L.C.', 'Limited Liability Company'];
const cap = s => s.trim().split(/\s+/).map(w => w ? w[0].toUpperCase() + w.slice(1).toLowerCase() : w).join(' ');
export function words(text) { return String(text || '').split(/[,;]+/).map(s => cap(s.replace(/[^A-Za-z0-9 &'-]/g, ''))).filter(Boolean).slice(0, 3); }
export function flags(name) {
  const out = [];
  if (/\bbank(s|ing|er)?\b/i.test(name)) out.push('Delaware § 18-102(5) bars "bank" in an LLC name unless the company is a regulated bank or similar entity.');
  return out;
}
export function compute(v = {}) {
  const k = words(v.keywords), place = cap(String(v.place || '').replace(/[^A-Za-z .'-]/g, '')).slice(0, 40);
  if (!k.length && !place) return { empty: 'Enter at least one keyword or a city or region to see LLC name ideas.' };
  const end = ENDINGS.includes(v.ending) ? v.ending : 'LLC';
  const nouns = INDUSTRY[v.industry] || INDUSTRY.general;
  const bases = [];
  const add = b => { if (b && !bases.includes(b)) bases.push(b); };
  for (const w of k) for (const n of nouns) add(`${w} ${n}`);
  if (k.length >= 2) add(`${k[0]} & ${k[1]}`), add(`${k[0]}${k[1].toLowerCase()}`);
  if (place) { for (const n of nouns.slice(0, 2)) add(`${place} ${n}`); if (k[0]) add(`${place} ${k[0]}`); }
  const ideas = bases.slice(0, 14).map(b => ({ name: `${b}${end === 'Limited Liability Company' ? ' ' : ', '}${end}`, notes: flags(b) }));
  const rows = ideas.map(i => [i.name, i.notes.join(' ') || 'No issue flagged. Check availability with your state.']);
  return { headline: { icon: 'sparkles', label: 'LLC name ideas', value: String(ideas.length) },
    tiles: [['building', 'Ending used', end, 'Allowed under Delaware § 18-102(1)']],
    notes: ['Every state requires an LLC name to be distinguishable from names already on file. Search your state\'s business name database before you file.', 'A state filing does not give trademark rights. Run a trademark search too.'],
    formula: 'Name = keyword or place + industry word + LLC ending.',
    table: { caption: 'Name ideas', head: ['Name', 'Notes'], rows }, summary: rows.map(r => `${r[0]}: ${r[1]}`) };
}
export const EXAMPLE = { keywords: 'maple, harbor', industry: 'consulting', place: 'Portland', ending: 'LLC' };
