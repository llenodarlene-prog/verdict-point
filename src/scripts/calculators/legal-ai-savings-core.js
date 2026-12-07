// Legal AI savings calculator. Pure arithmetic on the user's figures: hours saved each week per user, valued at an
// hourly cost or rate, minus the tool's cost. All inputs, including time saved, are the user's own estimates.
export const RULES_VERSION = '2026-12-07';
const money = n => n.toLocaleString('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
export function compute(v = {}) {
  if (!(v.users > 0) || !(v.hoursSaved > 0) || !(v.value > 0)) return { empty: 'Enter the number of users, hours saved per user each week, and the value of an hour.' };
  const users = Math.floor(v.users), weeks = v.weeks > 0 ? v.weeks : 48;
  const adopt = (v.adoption > 0 ? Math.min(100, v.adoption) : 100) / 100;
  const hours = users * adopt * v.hoursSaved * weeks, gross = hours * v.value;
  const cost = (v.seatCost > 0 ? v.seatCost * users * 12 : 0) + (v.setup > 0 ? v.setup : 0);
  const net = gross - cost, roi = cost ? net / cost * 100 : null;
  const payback = cost && gross > 0 ? cost / (gross / 12) : null;
  const rows = [['Hours saved a year', `${users} users × ${Math.round(adopt * 100)}% using it × ${v.hoursSaved} hours × ${weeks} weeks`, Math.round(hours).toLocaleString('en-US')], ['Value of time saved', `Hours × ${money(v.value)}`, money(gross)], ['Annual tool cost', `${money(v.seatCost > 0 ? v.seatCost : 0)} a seat a month × 12, plus setup`, money(cost)], ['Net annual savings', 'Value − cost', money(net)]];
  if (roi !== null) rows.push(['Return on cost', 'Net ÷ cost', `${Math.round(roi)}%`]);
  if (payback !== null) rows.push(['Payback period', 'Cost ÷ monthly value', `${payback.toFixed(1)} months`]);
  return { headline: { icon: 'chart-line', label: 'Net annual savings', value: money(net) },
    tiles: [['clock-check', 'Hours saved a year', Math.round(hours).toLocaleString('en-US'), 'Across all users'], ['cash', 'Value of time saved', money(gross), 'Before tool cost'], ['report-money', 'Annual tool cost', money(cost), 'Seats and setup'], ...(payback !== null ? [['calendar-event', 'Payback', `${payback.toFixed(1)} months`, 'At this pace']] : [])],
    notes: ['Saved time only becomes money if it turns into more billed work, lower overtime, or fewer hires. On flat-fee work it raises margin; on hourly work it can lower revenue unless freed hours are rebilled.'],
    formula: 'Net savings = (users × adoption × hours saved a week × weeks × value per hour) − (seat cost × users × 12 + setup).',
    table: { caption: 'How the savings estimate is built', head: ['Item', 'Basis', 'Result'], rows }, summary: rows.map(r => `${r[0]}: ${r[2]}`) };
}
export const EXAMPLE = { users: '10', hoursSaved: '3', value: '150', adoption: '70', weeks: '48', seatCost: '100', setup: '2500' };
