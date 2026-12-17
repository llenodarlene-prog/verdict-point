import test from 'node:test';
import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import { existsSync } from 'node:fs';

const readJson = async file => JSON.parse(await readFile(file, 'utf8'));

test('MCP data lists only live pages that have a Markdown copy', { skip: !existsSync('dist/mcp/data.json') }, async () => {
  const data = await readJson('dist/mcp/data.json');
  assert.ok(data.articles.length > 0);
  for (const a of data.articles) {
    assert.ok(existsSync(`dist${a.path}index.md`), `${a.path} has no index.md`);
    assert.notEqual(a.path, '/404/');
  }
  assert.equal(data.server.name, (await readJson('data/mcp.json')).name);
});

test('Server Card and AI catalog point at the MCP endpoint', { skip: !existsSync('dist/.well-known/mcp/server-card.json') }, async () => {
  const card = await readJson('dist/.well-known/mcp/server-card.json');
  assert.deepEqual(card, await readJson('dist/mcp/server-card.json'));
  assert.match(card.remotes[0].url, /\/mcp\/$/);
  assert.ok(card.description.length <= 100);
  const catalog = await readJson('dist/.well-known/ai-catalog.json');
  assert.match(catalog.entries[0].url, /\/mcp\/server-card$/);
});
