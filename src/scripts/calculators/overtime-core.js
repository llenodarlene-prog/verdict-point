// Overtime calculator. Federal: FLSA overtime is "not less than time and one-half" the regular rate for hours over 40 in
// a workweek (DOL WHD overtime page and Fact Sheet #23). Hours cannot be averaged across weeks. California mode follows the
// DLSE overtime FAQ: 1.5x for hours over 8 up to 12 in a workday, 2x over 12, 1.5x for the first 8 hours on the seventh
// consecutive day and 2x beyond 8 that day, and 1.5x for hours over 40 in the workweek not already paid as overtime.
export const RULES_VERSION = 'DOL WHD overtime and Fact Sheet #23 (Oct 2019); California DLSE overtime FAQ; reviewed 2026-12-16';
const money = n => n.toLocaleString('en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: 2, maximumFractionDigits: 2 });
const h = n => `${Math.round(n * 100) / 100} h`;
export function parseDays(text) {
  return String(text || '').split(/[,;\s]+/).map(Number).filter(n => Number.isFinite(n) && n >= 0 && n <= 24).slice(0, 7);
}
export function california(days) {
  let reg = 0, ot = 0, dt = 0;
  days.forEach((hrs, i) => {
    if (i === 6 && days.length === 7 && days.every(d => d > 0)) { ot += Math.min(hrs, 8); dt += Math.max(0, hrs - 8); return; }
    reg += Math.min(hrs, 8); ot += Math.max(0, Math.min(hrs, 12) - 8); dt += Math.max(0, hrs - 12);
  });
  const weekly = Math.max(0, reg - 40); reg -= weekly; ot += weekly;
  return { reg, ot, dt };
}
export function compute(v = {}) {
  if (!(v.rate > 0)) return { empty: 'Enter your regular hourly rate and your hours.' };
  let reg, ot, dt = 0;
  if (v.mode === 'california') {
    const d = parseDays(v.days);
    if (!d.length) return { empty: 'Enter your hours for each day, separated by commas, for California mode.' };
    ({ reg, ot, dt } = california(d));
  } else {
    if (!(v.week > 0)) return { empty: 'Enter the total hours you worked this workweek.' };
    reg = Math.min(v.week, 40); ot = Math.max(0, v.week - 40);
  }
  const regPay = reg * v.rate, otPay = ot * v.rate * 1.5, dtPay = dt * v.rate * 2, total = regPay + otPay + dtPay;
  const rows = [['Regular hours', `${h(reg)} × ${money(v.rate)}`, money(regPay)], ['Overtime hours (1.5x)', `${h(ot)} × ${money(v.rate * 1.5)}`, money(otPay)]];
  if (v.mode === 'california') rows.push(['Double-time hours (2x)', `${h(dt)} × ${money(v.rate * 2)}`, money(dtPay)]);
  rows.push(['Total gross pay', '', money(total)]);
  return { headline: { icon: 'clock-hour-4', label: 'Overtime and double-time pay', value: money(otPay + dtPay) },
    tiles: [['cash', 'Total gross pay', money(total), 'Before taxes'], ['clock-check', 'Overtime hours', h(ot + dt), v.mode === 'california' ? `${h(ot)} at 1.5x, ${h(dt)} at 2x` : 'Hours over 40 at 1.5x'], ['coin', 'Overtime rate', money(v.rate * 1.5), 'Time and a half']],
    notes: ['This uses your regular hourly rate. Under the FLSA, the regular rate includes most other pay, such as nondiscretionary bonuses, which can raise the overtime rate.', 'Exempt employees, such as many salaried professionals, are not owed overtime. Other states have their own rules.'],
    formula: v.mode === 'california' ? 'California: hours over 8 to 12 in a day at 1.5x, over 12 at 2x; seventh consecutive day first 8 hours at 1.5x, rest at 2x; other hours over 40 a week at 1.5x.' : 'Federal: overtime pay = hours over 40 × regular rate × 1.5.',
    table: { caption: 'Pay for this workweek', head: ['Item', 'Calculation', 'Amount'], rows }, summary: rows.map(r => `${r[0]}: ${r[2]}`) };
}
export const EXAMPLE = { rate: '24', mode: 'federal', week: '48', days: '' };
