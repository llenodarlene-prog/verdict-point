// PFAS water test and claim-scope checker. No payout estimate. Compares the user's water report results with EPA's
// 2024 PFAS drinking water limits (MCLs) as EPA's page lists them (last updated 2026-05-18, read 2026-12-08), lists the
// health effects ATSDR associates with specific PFAS (page dated 2025-07-22), and notes the AFFF MDL No. 2873 scope.
export const RULES_VERSION = 'EPA PFAS NPDWR page (updated 2026-05-18), ATSDR health effects page (2025-07-22), D.S.C. MDL 2873 page, reviewed 2026-12-08';
export const MCL = { pfoa: ['PFOA', 4.0], pfos: ['PFOS', 4.0], pfhxs: ['PFHxS', 10], pfna: ['PFNA', 10], genx: ['HFPO-DA (GenX)', 10] };
export const ATSDR = [['Increases in cholesterol levels', 'PFOA, PFOS, PFNA, PFDA'], ['Lower antibody response to some vaccines', 'PFOA, PFOS, PFHxS, PFDA'], ['Changes in liver enzymes', 'PFOA, PFOS, PFHxS'], ['Pregnancy-induced hypertension and preeclampsia', 'PFOA, PFOS'], ['Small decreases in birth weight', 'PFOA, PFOS'], ['Kidney and testicular cancer', 'PFOA']];
export function compute(v = {}) {
  const entered = Object.entries(MCL).filter(([k]) => v[k] >= 0 && v[k] !== undefined && v[k] !== null && v[k] !== '');
  if (!entered.length && !v.afff) return { empty: 'Enter PFAS results from your water report (in parts per trillion), or tick the firefighting foam box.' };
  const rows = entered.map(([k, [name, mcl]]) => [name, `EPA MCL ${mcl} ppt`, v[k] > mcl ? `${v[k]} ppt, above the limit (${(v[k] / mcl).toFixed(1)}×)` : `${v[k]} ppt, at or below the limit`]);
  const over = entered.filter(([k, [, mcl]]) => v[k] > mcl).map(([, [n]]) => n);
  const notes = ['EPA set these limits in April 2024. Systems have until 2027 for initial monitoring and until 2029 to fix exceedances. On May 18, 2026, EPA proposed keeping the PFOA and PFOS limits with an option to extend compliance to 2031, and rescinding the PFHxS, PFNA, GenX, and Hazard Index limits.', 'Compliance is based on running annual averages at the sampling point, so a single high result is not by itself a violation.'];
  if (v.afff) notes.push('Federal AFFF (firefighting foam) lawsuits are consolidated in MDL No. 2873 in the District of South Carolina, before Judge Richard M. Gergel. Claims there include personal injury, medical monitoring, and property damage. Talk to a lawyer about eligibility and any deadlines.');
  notes.push('ATSDR lists associations, not proof that PFAS caused a person\'s illness. Talk to a doctor about health concerns.');
  ATSDR.forEach(([e, s]) => rows.push([e, 'ATSDR-listed association', s]));
  return { headline: { icon: 'search', label: 'Results above EPA limits', value: entered.length ? (over.length ? over.join(', ') : 'None') : 'No results entered' },
    tiles: [['list-details', 'Results checked', String(entered.length), 'Against 2024 EPA MCLs'], ['scale', 'Above the limit', String(over.length), over.join(', ') || 'None'], ...(v.afff ? [['file-description', 'AFFF lawsuits', 'MDL No. 2873', 'D.S.C.']] : [])],
    notes, formula: 'Each result is compared with EPA\'s maximum contaminant level for that PFAS, in parts per trillion. No payout estimate is given.',
    table: { caption: 'Your PFAS results and related sources', head: ['Item', 'Basis', 'Result'], rows }, summary: rows.map(r => `${r[0]}: ${r[2]}`) };
}
export const EXAMPLE = { pfoa: '6.2', pfos: '3.1', pfhxs: '2', afff: true };
