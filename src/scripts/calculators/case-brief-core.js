// Case brief generator. Arranges the user's own notes into the standard case brief layout (citation, facts, procedural
// history, issue, holding, reasoning, rule, and notes). It adds no legal content of its own.
import { clean } from './doc-common.js';
export const RULES_VERSION = '2026-12-07';
const P = (s, max = 2000) => clean(s, max);
export function compute(v = {}) {
  const name = P(v.caseName, 200);
  if (!name) return { empty: 'Enter the case name to start your brief.' };
  const parts = [['Citation', [P(v.citation, 200), P(v.court, 200), P(v.year, 10)].filter(Boolean).join(', ')], ['Facts', P(v.facts)], ['Procedural history', P(v.procedure)], ['Issue', P(v.issue)], ['Holding', P(v.holding)], ['Reasoning', P(v.reasoning)], ['Rule', P(v.rule)], ['Concurrence or dissent', P(v.separate)], ['Notes', P(v.notes)]];
  const filled = parts.filter(([, t]) => t), missing = parts.filter(([h, t]) => !t && !['Concurrence or dissent', 'Notes'].includes(h)).map(([h]) => h);
  const sections = filled.map(([h, t]) => [h, t]);
  return { headline: { icon: 'file-description', label: 'Case brief', value: name },
    tiles: [['list-details', 'Sections filled', `${filled.length} of 9`, 'Concurrence and notes are optional'], ...(missing.length ? [['search', 'Still to write', String(missing.length), missing.join(', ')]] : [])],
    notes: ['The brief uses only what you typed. Check every fact and quote against the opinion itself.', ...(missing.length ? [`Add: ${missing.join(', ')}.`] : [])],
    formula: 'Layout: citation, facts, procedural history, issue, holding, reasoning, rule, then optional separate opinions and notes.',
    table: { caption: `Case brief: ${name}`, head: ['Section', 'Text'], rows: sections }, summary: [`CASE BRIEF: ${name.toUpperCase()}`, '', ...sections.flatMap(([h, t]) => [h, t, ''])] };
}
export const EXAMPLE = { caseName: 'Sample v. Example', citation: '123 Sample Rptr. 456', court: 'Court of Appeals', year: '2020', facts: 'A buyer paid for goods that the seller never delivered.', procedure: 'The trial court ruled for the seller. The buyer appealed.', issue: 'Does a seller breach the contract by failing to deliver on the agreed date?', holding: 'Yes. Reversed and remanded.', reasoning: 'The contract set a firm delivery date, and the seller gave no valid excuse for missing it.', rule: 'Failure to deliver on a firm contract date, without excuse, is a breach.', notes: 'Hypothetical example for practice only.' };
