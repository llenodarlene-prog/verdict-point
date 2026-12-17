// Every PHP calculator in src/mcp/calc/ must give the same output as its browser engine, on the page example and on
// hundreds of generated inputs. A difference in any number, label, or note fails the test.
import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { readFile } from 'node:fs/promises';

const php = args => execFileSync('php', ['tests/support/calc-run.php', ...args.flags], { input: args.input ?? '', maxBuffer: 1 << 28 }).toString();
let available = true;
try { execFileSync('php', ['-v']); } catch { available = false; }

// Small seeded random generator, so a failure can be reproduced.
let seed = 20261217;
const rand = () => ((seed = (seed * 1103515245 + 12345) % 2147483648) / 2147483648);
const pick = list => list[Math.floor(rand() * list.length)];
const day = () => new Date(Date.UTC(2017 + Math.floor(rand() * 11), Math.floor(rand() * 12), 1 + Math.floor(rand() * 28))).toISOString().slice(0, 10);

// Browser values: numbers parsed, blanks left out, selects as strings ('' for none), checkboxes as booleans.
function fromExample(example, inputs) {
  const v = {};
  for (const [key, field] of Object.entries(inputs)) {
    const raw = example[key];
    const type = field.type || 'number';
    if (type === 'bool') v[key] = raw === true;
    else if (raw === undefined || raw === '' || raw === null) v[key] = null;
    else v[key] = type === 'number' && !field.choices ? Number(raw) : raw;
  }
  return v;
}
function generate(example, inputs) {
  const v = {};
  for (const [key, field] of Object.entries(inputs)) {
    const type = field.type || 'number', base = example[key];
    if (field.choices) { v[key] = field.optional && rand() < 0.2 ? null : pick(field.choices); continue; }
    if (type === 'bool') { v[key] = rand() < 0.5; continue; }
    if (field.optional && rand() < 0.15) { v[key] = null; continue; }
    if (type === 'date') { v[key] = day(); continue; }
    if (type === 'text') { v[key] = field.sample ? pick(field.sample) : 'x'; continue; }
    const min = field[0], max = field[1];
    const roll = rand();
    let n;
    if (roll < 0.08) n = min;
    else if (field.integer) n = Math.min(max, min + Math.floor(rand() * Math.min(max - min + 1, Number(base) > 0 ? Number(base) * 3 + 2 : 60)));
    else {
      const scale = Number(base) > 0 ? Number(base) : Math.min(max, 1000);
      n = Math.min(max, Math.max(min, Math.round(scale * (rand() * 2.5) * 100) / 100));
    }
    v[key] = n;
  }
  return v;
}
// The browser engine sees blanks as missing keys and an empty select as ''.
const toBrowser = (v, inputs) => Object.fromEntries(Object.entries(v).flatMap(([k, x]) => x === null ? (inputs[k].choices ? [[k, '']] : []) : [[k, x]]));

test('PHP calculators match their browser engines', { skip: !available && 'php not installed' }, async () => {
  const specs = JSON.parse(php({ flags: ['--spec'] }));
  const tools = JSON.parse(await readFile('data/tools.json', 'utf8'));
  const cases = [], expected = [];
  for (const [id, spec] of Object.entries(specs)) {
    assert.ok(tools.some(tool => tool.url === spec.url && tool.url.split('/').filter(Boolean).pop() === id), `${id} must match a tool URL`);
    const core = spec.core.startsWith('adapter:') ? (await import('./support/mcp-adapters.mjs'))[spec.core.slice(8)] : await import(`../src/scripts/calculators/${spec.core}-core.js`);
    const runs = [fromExample(core.EXAMPLE, spec.inputs), ...Array.from({ length: 150 }, () => generate(core.EXAMPLE, spec.inputs))];
    for (const inputs of runs) {
      cases.push({ id, inputs });
      expected.push(JSON.parse(JSON.stringify(core.compute(toBrowser(inputs, spec.inputs)))));
    }
  }
  const actual = JSON.parse(php({ flags: [], input: JSON.stringify(cases) }));
  for (let i = 0; i < cases.length; i++) {
    assert.deepStrictEqual(actual[i], expected[i], `${cases[i].id} differs for ${JSON.stringify(cases[i].inputs)}`);
  }
});
