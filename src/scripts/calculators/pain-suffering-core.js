// Pain and suffering calculator. Shows two common illustrative methods on the user's own figures: a multiplier applied
// to economic losses, and a per diem rate times days of recovery. No multiplier or rate is preset: the user picks both.
// Courts, juries, and insurers are not bound by either method, and some states cap non-economic damages.
export const RULES_VERSION = 'Illustrative multiplier and per diem methods on user inputs, reviewed 2026-12-16';
const money = n => n.toLocaleString('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
export function compute(v = {}) {
  const econ = (v.medical || 0) + (v.wages || 0);
  const hasMult = econ > 0 && v.low > 0 && v.high > 0;
  const hasDiem = v.daily > 0 && v.days > 0;
  if (!hasMult && !hasDiem) return { empty: 'Enter your medical bills and lost wages with a low and high multiplier, or a per diem rate and days of recovery.' };
  const lo = Math.min(v.low || 0, v.high || 0), hi = Math.max(v.low || 0, v.high || 0);
  const rows = [['Medical bills', 'Your entry', money(v.medical || 0)], ['Lost wages', 'Your entry', money(v.wages || 0)], ['Economic losses', 'Medical + wages', money(econ)]];
  const tiles = [];
  let headline;
  if (hasMult) {
    rows.push([`Multiplier method, low (×${lo})`, `${money(econ)} × ${lo}`, money(econ * lo)], [`Multiplier method, high (×${hi})`, `${money(econ)} × ${hi}`, money(econ * hi)]);
    tiles.push(['math-function', 'Multiplier range', `${money(econ * lo)} to ${money(econ * hi)}`, `×${lo} to ×${hi} on ${money(econ)}`]);
    headline = { icon: 'scale', label: 'Illustrative pain and suffering range (multiplier)', value: `${money(econ * lo)} to ${money(econ * hi)}` };
  }
  if (hasDiem) {
    const d = v.daily * v.days;
    rows.push(['Per diem method', `${money(v.daily)} × ${v.days} days`, money(d)]);
    tiles.push(['calendar-event', 'Per diem total', money(d), `${money(v.daily)} a day for ${v.days} days`]);
    if (!headline) headline = { icon: 'scale', label: 'Illustrative pain and suffering (per diem)', value: money(d) };
  }
  if (econ > 0) tiles.push(['receipt', 'Economic losses', money(econ), 'Medical bills plus lost wages']);
  return { headline, tiles,
    notes: ['These are teaching examples, not a prediction. No court, jury, or insurer is required to use either method.', 'Some states cap non-economic damages in certain cases, such as medical malpractice. Check your state law.'],
    formula: 'Multiplier method = (medical bills + lost wages) × multiplier. Per diem method = daily rate × days of recovery.',
    table: { caption: 'How the figures were built', head: ['Item', 'Calculation', 'Amount'], rows }, summary: rows.map(r => `${r[0]}: ${r[2]}`) };
}
export const EXAMPLE = { medical: '18000', wages: '6000', low: '1.5', high: '3', daily: '150', days: '120' };
