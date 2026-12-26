// MCP views of the calculators whose pages call several engine functions instead of one compute(). Each adapter calls
// the browser engine exactly as its page does, and returns the figures the page shows. The PHP ports in src/mcp/calc/
// must return the same output (tests/mcp-calculators.test.mjs).
import * as kpi from '../../src/scripts/calculators/law-firm-kpi-core.js';
import * as seo from '../../src/scripts/calculators/law-firm-seo-roi-core.js';
import * as bill from '../../src/scripts/calculators/billable-hours-core.js';
import * as interest from '../../src/scripts/calculators/judgment-interest-core.js';
import * as deadline from '../../src/scripts/calculators/legal-deadline-core.js';

export const lawFirmKpi = {
  EXAMPLE: kpi.EXAMPLE,
  compute(v) {
    const f = Object.fromEntries(Object.entries(v).filter(([, x]) => typeof x === 'number'));
    const errors = kpi.consistencyErrors(f);
    if (errors.length) return { empty: errors[0][1] };
    const kpis = kpi.calculateKpis(f).map(({ section, key, label, unit, formula, value, definition }) => ({ section, key, label, unit, formula, value, definition }));
    if (!kpis.some(k => k.value !== null)) return { empty: 'Enter the figures for at least one KPI, such as billable hours and total work hours.' };
    return { kpis };
  }
};

export const lawFirmSeoRoi = {
  EXAMPLE: { ...seo.EXAMPLE.shared, ...Object.fromEntries(seo.SCENARIOS.flatMap(s => Object.entries(seo.EXAMPLE.funnels[s]).map(([k, x]) => [`${s}.${k}`, x]))) },
  compute(v) {
    const shared = {}, funnels = {};
    for (const k of Object.keys(seo.SHARED)) if (typeof v[k] === 'number') shared[k] = v[k];
    for (const s of seo.SCENARIOS) { funnels[s] = {}; for (const k of Object.keys(seo.FUNNEL)) if (typeof v[`${s}.${k}`] === 'number') funnels[s][k] = v[`${s}.${k}`]; }
    const errors = seo.rangeErrors(shared, funnels);
    if (errors.length) return { empty: `${errors[0][0]}: ${errors[0][1]}` };
    if (shared.setupCost === undefined) shared.setupCost = 0;
    if (shared.rampMonths === undefined) shared.rampMonths = 0;
    const ready = seo.SCENARIOS.filter(s => Object.keys(seo.FUNNEL).every(k => funnels[s][k] !== undefined));
    if (!Object.keys(seo.SHARED).every(k => shared[k] !== undefined) || !ready.length) return { empty: 'Add your costs, fees, and margin, then fill in at least one scenario to see ROI, payback, and break-even clients.' };
    const scenarios = Object.fromEntries(ready.map(s => { const { rows, ...r } = seo.modelScenario(shared, funnels[s]); return [s, r]; }));
    return { lead: scenarios.base ? 'base' : ready[0], months: shared.months, scenarios };
  }
};

export const billableHours = {
  EXAMPLE: { tool: 'time', minutes: 47, increment: 6, rounding: 'up', rate: 300 },
  compute(v) {
    if (v.tool === 'target') {
      if (!(v.annualTarget >= 1) || !(v.workingWeeks >= 1) || !(v.workdaysPerWeek >= 1)) return { empty: 'Enter the annual target, working weeks, and workdays per week.' };
      return { target: bill.calculateTargetPlan({ annualTarget: v.annualTarget, completedHours: v.completedHours ?? 0, workingWeeks: v.workingWeeks, completedWeeks: Math.min(v.completedWeeks ?? 0, v.workingWeeks), workdaysPerWeek: v.workdaysPerWeek }) };
    }
    if (v.tool === 'revenue') {
      if (!(v.attorneys >= 1) || typeof v.rate !== 'number' || !(v.weeklyHours >= 1) || !(v.workingWeeks >= 1) || typeof v.utilization !== 'number') return { empty: 'Enter attorneys, hourly rate, weekly hours, working weeks, and utilization.' };
      return { revenue: bill.calculateFirmRevenue({ attorneys: v.attorneys, hourlyRate: v.rate, weeklyHours: v.weeklyHours, workingWeeks: v.workingWeeks, utilizationRate: v.utilization, realizationRate: v.realization ?? 100, collectionRate: v.collection ?? 100 }) };
    }
    if (v.tool === 'metrics') {
      if (typeof v.billableHours !== 'number') return { empty: 'Enter billable hours, with total work hours or an hourly rate.' };
      return { metrics: bill.calculateFirmMetrics({ totalWorkHours: v.totalWorkHours, billableHours: v.billableHours, hourlyRate: v.rate, realizationRate: v.realization ?? 100, collectionRate: v.collection ?? 100 }) };
    }
    if (typeof v.minutes !== 'number') return { empty: 'Enter the minutes worked.' };
    return { time: bill.calculateTimeEntry({ totalMinutes: v.minutes, incrementMinutes: v.increment ?? 6, roundingMethod: v.rounding || 'up', hourlyRate: v.rate }) };
  }
};

export const judgmentInterest = {
  EXAMPLE: { principal: 250000, rate: 4.05, judgmentDate: '2024-03-15', paymentDate: '2026-12-01', basis: '365' },
  compute(v) {
    const start = interest.parseDate(v.judgmentDate), end = interest.parseDate(v.paymentDate);
    if (!(v.principal >= 0.01) || typeof v.rate !== 'number' || start === null || end === null) return { empty: 'Enter the judgment amount, the 28 U.S.C. 1961 rate, the judgment date, and the payment date.' };
    if (end < start) return { empty: 'The payment date must be on or after the judgment date.' };
    const r = interest.calculateJudgmentInterest({ principal: v.principal, ratePercent: v.rate, judgmentDate: start, paymentDate: end, basis: v.basis === 'actual' ? 'actual' : 365 });
    return { ...r, periods: r.periods.map(p => ({ year: p.year, start: interest.isoDate(p.start), end: interest.isoDate(p.end), days: p.days, yearLength: p.yearLength, opening: Math.round(p.openingCents) / 100, interest: Math.round(p.interestCents) / 100, compounded: p.compounded })) };
  }
};

export const legalDeadline = {
  EXAMPLE: { start: '2026-12-18', days: 30, direction: 'forward', mode: 'calendar', includeStart: false, adjust: 'roll', holidays: true },
  compute(v) {
    const start = deadline.parseDate(v.start);
    if (start === null || !Number.isInteger(v.days)) return { empty: 'Enter a start date (YYYY-MM-DD, 1990 to 2100) and a whole number of days.' };
    const r = deadline.calculateDeadline({ start, days: v.days, direction: v.direction === 'backward' ? 'backward' : 'forward', mode: v.mode === 'business' ? 'business' : 'calendar', includeStart: v.includeStart === true, adjust: v.adjust === 'none' ? 'none' : 'roll', holidays: v.holidays !== false });
    return { deadline: deadline.isoDate(r.deadline), deadlineText: deadline.longDate(r.deadline), lastCounted: deadline.isoDate(r.lastCounted), rolled: r.rolled, rolledDays: r.rolledDays, landsOnExcluded: r.landsOnExcluded, calendarSpan: r.calendarSpan,
      skipped: r.steps.filter(s => s.kind === 'skip' || s.kind === 'roll').map(s => ({ date: deadline.isoDate(s.date), reason: s.note })) };
  }
};
