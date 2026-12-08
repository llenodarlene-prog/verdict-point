// UBE score calculator (legacy UBE). NCBE: "The MBE is weighted 50%, the MEE 30%, and the MPT 20%", MEE and MPT are
// scaled to the MBE, and totals are reported on a 400-point scale (ncbex.org/exams/ube/scores, read 2026-12-08).
// Estimate: total = 2 × (0.5 × MBE + 0.3 × MEE + 0.2 × MPT), with every component on the MBE scale.
// Minimum passing scores and maximum transfer ages are NCBE's published tables, read 2026-12-08.
export const RULES_VERSION = 'NCBE UBE scores, minimum scores, and maximum score age pages, reviewed 2026-12-08';
const MIN = { 260: ['Alabama', 'Iowa', 'Minnesota', 'Missouri', 'New Mexico', 'North Dakota', 'Oklahoma', 'Utah'], 264: ['Indiana'], 266: ['Connecticut', 'District of Columbia', 'Idaho', 'Illinois', 'Kansas', 'Kentucky', 'Maryland', 'Montana', 'New Jersey', 'New York', 'South Carolina', 'Washington', 'Virgin Islands'], 268: ['Michigan'], 270: ['Alaska', 'Arizona', 'Arkansas', 'Colorado', 'Maine', 'Massachusetts', 'Nebraska', 'New Hampshire', 'North Carolina', 'Ohio', 'Oregon', 'Pennsylvania', 'Rhode Island', 'Tennessee', 'Texas', 'Vermont', 'West Virginia', 'Wyoming'] };
const AGE = { '2 years': ['North Dakota', 'Rhode Island'], '2 years/5 years': ['Iowa'], '25 months': ['Alabama'], '30 months': ['Pennsylvania'], '3 years': ['Arkansas', 'Maine', 'Maryland', 'Massachusetts', 'Michigan', 'Minnesota', 'Montana', 'Nebraska', 'New Jersey', 'New Mexico', 'New York', 'North Carolina', 'Oklahoma', 'Oregon', 'South Carolina', 'Virgin Islands', 'West Virginia'], '3 years/5 years': ['Colorado', 'New Hampshire', 'Tennessee', 'Utah', 'Vermont', 'Wyoming'], '37 months': ['Idaho'], '40 months': ['Washington'], '4 years': ['Illinois'], '5 years': ['Alaska', 'Arizona', 'Connecticut', 'District of Columbia', 'Indiana', 'Kansas', 'Kentucky', 'Missouri', 'Ohio', 'Texas'] };
export const MINIMUM = Object.fromEntries(Object.entries(MIN).flatMap(([s, js]) => js.map(j => [j, +s])));
export const MAX_AGE = Object.fromEntries(Object.entries(AGE).flatMap(([a, js]) => js.map(j => [j, a])));
export const JURISDICTIONS = Object.keys(MINIMUM).sort();
export function compute(v = {}) {
  const ok = x => x > 0 && x <= 200;
  if (![v.mbe, v.mee, v.mpt].every(ok)) return { empty: 'Enter your scaled MBE, MEE, and MPT scores (each on the 200-point MBE scale) to estimate your UBE total.' };
  const total = Math.round(2 * (0.5 * v.mbe + 0.3 * v.mee + 0.2 * v.mpt) * 10) / 10;
  const passing = JURISDICTIONS.filter(j => total >= MINIMUM[j]);
  const j = v.jurisdiction && MINIMUM[v.jurisdiction] ? v.jurisdiction : null;
  const rows = [['MBE (50%)', 'Scaled score', String(v.mbe)], ['MEE (30%)', 'Scaled to the MBE', String(v.mee)], ['MPT (20%)', 'Scaled to the MBE', String(v.mpt)], ['Estimated UBE total', '2 × weighted average', total.toFixed(1)], ['Jurisdictions where this meets the minimum', `Of ${JURISDICTIONS.length} listed`, String(passing.length)]];
  if (j) rows.push([`${j} minimum`, 'NCBE minimum score table', String(MINIMUM[j])], [`${j} transfer limit`, 'Maximum age of a transferred score', MAX_AGE[j] || 'Not listed']);
  return { headline: { icon: 'chart-bar', label: 'Estimated UBE total score', value: total.toFixed(1) },
    tiles: [['list-details', 'Meets the minimum in', `${passing.length} jurisdictions`, 'Legacy UBE'], ...(j ? [['scale', j, total >= MINIMUM[j] ? 'Meets the minimum' : `${(MINIMUM[j] - total).toFixed(1)} points short`, `Minimum ${MINIMUM[j]}`]] : [])],
    notes: ['NCBE computes official totals. This estimate uses its published weights and may differ slightly because of rounding.', 'Between July 2026 and July 2028, most jurisdictions move to the NextGen UBE, scored on a 500 to 750 scale. This calculator covers the legacy UBE only.', 'Rules change. Confirm the minimum and transfer limit with the jurisdiction\'s bar admission agency.'],
    formula: 'UBE total ≈ 2 × (0.5 × MBE + 0.3 × MEE + 0.2 × MPT), with each part on the MBE scale.',
    table: { caption: 'Your estimated UBE score', head: ['Part', 'Basis', 'Score'], rows }, summary: [...rows.map(r => `${r[0]}: ${r[2]}`), `Meets the minimum in: ${passing.join(', ') || 'none listed'}`] };
}
export const EXAMPLE = { mbe: '140', mee: '132', mpt: '135', jurisdiction: 'New York' };
