// Contract review cost calculator. Pure arithmetic on the user's figures: contracts × hours each × rate, compared with
// an optional flat fee per contract and an optional software-assisted scenario.
export const RULES_VERSION = '2026-12-07';
const money = n => n.toLocaleString('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
export function compute(v = {}) {
  if (!(v.contracts > 0) || !(v.hours > 0) || !(v.rate > 0)) return { empty: 'Enter the number of contracts, hours per contract, and the hourly rate.' };
  const hourly = v.contracts * v.hours * v.rate;
  const flat = v.flatFee > 0 ? v.contracts * v.flatFee : null;
  const cut = (v.timeSaved > 0 ? Math.min(100, v.timeSaved) : 0) / 100;
  const tool = cut || v.toolCost > 0 ? v.contracts * v.hours * (1 - cut) * v.rate + (v.toolCost > 0 ? v.toolCost : 0) : null;
  const options = [['Hourly review', hourly], ...(flat !== null ? [['Flat fee per contract', flat]] : []), ...(tool !== null ? [['Software-assisted review', tool]] : [])];
  const best = options.reduce((a, b) => (b[1] < a[1] ? b : a));
  const rows = [['Hourly review', `${v.contracts} × ${v.hours} hours × ${money(v.rate)}`, money(hourly)]];
  if (flat !== null) rows.push(['Flat fee per contract', `${v.contracts} × ${money(v.flatFee)}`, money(flat)]);
  if (tool !== null) rows.push(['Software-assisted review', `Hours cut ${Math.round(cut * 100)}%, plus ${money(v.toolCost > 0 ? v.toolCost : 0)} for the tool`, money(tool)]);
  rows.push(['Lowest-cost option', 'Smallest total above', best[0]]);
  return { headline: { icon: 'file-invoice', label: 'Hourly review cost', value: money(hourly) },
    tiles: [['coin', 'Cost per contract', money(hourly / v.contracts), 'Hourly review'], ['scale', 'Lowest-cost option', best[0], money(best[1])], ...(options.length > 1 ? [['report-money', 'Difference', money(hourly - best[1]), 'Hourly vs lowest']] : [])],
    notes: ['Hours per contract depend on length, risk, and whether you start from your own template or the other side\'s paper. Time savings from software are your own estimate.'],
    formula: 'Hourly cost = contracts × hours per contract × rate. Software cost = hours × (1 − time saved) × rate + tool cost.',
    table: { caption: 'Contract review cost comparison', head: ['Option', 'Basis', 'Total'], rows }, summary: rows.map(r => `${r[0]}: ${r[2]}`) };
}
export const EXAMPLE = { contracts: '40', hours: '2.5', rate: '350', flatFee: '650', timeSaved: '30', toolCost: '2000' };
