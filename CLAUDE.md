# CLAUDE.md — Verdict Point

This is the source-of-truth repository for Verdict Point. Implement approved work without inventing brand facts, content evidence, publication dates, authors, or deployment credentials.

## Authority order

1. The current task packet.
2. The exact master, research, keyword, and drafting guidelines linked in `docs/GUIDELINES.md`.
3. `data/tracker-provenance.json` and tracker-derived files in `data/`.
4. `data/site.json`, `data/navigation.json`, and `data/site-architecture.json`.
5. Approved sources recorded in each content research record and `data/claims.json`.
6. Repository implementation docs.

If sources conflict, stop and report the exact conflict. The tracker controls title, primary keyword, cluster, status, URL slug, launch links, silo, SEO title, and meta description.

## Required sequence

1. Inspect the tracker record and status. Do not draft `Hold / SERP Review` or `Backlog` items without approval.
2. Confirm the exact URL, keyword, content type, evidence plan, silo role, and approved link targets.
3. Create a `feature/*` branch. Never push directly to `staging` or `main`.
4. Research before drafting. Complete every field in `docs/RESEARCH-RECORD.md`, including Ubersuggest retrievals (the required SEO platform; preserve historical Ahrefs data with its original attribution, but do not require new Ahrefs access), five competitor maps, statistics methodology, content gaps, value-add, and section-level evidence planning.
5. Use `npm run new:content -- <article|blog> <1-10>` for launch content. Do not hand-invent paths.
6. Keep `draft: true` until evidence, links, metadata, dates, images, disclosures, and all checks are complete.
7. Run `npm run verify`; do not weaken a failing check.
8. Review generated drift with `git diff --exit-code` after a clean build.
9. Open a PR into `staging`. Production requires human approval.

## Editorial rules

- Publishable pieces are 2,000–2,500 words; never exceed 2,600 without approval.
- Use the exact primary keyword in SEO title, meta description, H1, slug, introduction, and body. Use eight exact occurrences when the project rule applies.
- Articles place `Key Statistics and Data` immediately after the introduction. Blogs place `Key Takeaways` there and use `Frequently Asked Questions` before Resources.
- `Key Takeaways`, `Key Statistics and Data`, and `Frequently Asked Questions` never have an intro sentence. Start directly with the first bullet or the first question.
- Follow hub-and-spoke silos (`docs/SEO-AEO-GEO.md`): every spoke links up to its pillar in body text, every pillar links down to each published or scheduled spoke in the same release, and every post has at least two inbound body links. `npm run check:silos` enforces it.
- Use every approved launch target naturally and no unrelated launch-set links. Avoid mechanical anchors such as “click here,” “learn more,” “our guide,” “our page,” or “deep dive.”
- Use two or three reputable external links contextually before Resources. Put additional approved sources in Resources. Every cited URL must match a verified research source; Resources never substitutes for body citations.
- Preserve the real evidence year. Label estimates, forecasts, calculations, partial-year data, and sponsored studies.
- Apply the Editorial QA SOP (`docs/EDITORIAL-QA.md`) to every post: direct answer early, title promise fulfilled, verified evidence with its context, a named added-value contribution, natural links that pass the three-part test, and a PASS / REVISE / HOLD status before publishing.
- Claude fact-checks every post itself before sign-off: open each cited source live, confirm every number, date, and wording claim against the page text, fix or cut anything the page does not state, and report the result claim by claim. Search snippets and third-party summaries never count as verification; if a source cannot be opened, say so and find a primary source that can.
- Never fabricate anecdotes, experience, testimonials, results, authors, credentials, contacts, prices, or claims.
- No em dashes. Target clear Grade 8–9 prose, short paragraphs, active voice, and varied sentence rhythm.
- High- and medium-severity repository AI kill-list entries are enforced. If a flagged term is technically necessary, add the exact term to the semicolon-separated `ai_exceptions` field and explain it in `ai_exception_reason`.

## Technical and deployment rules

- Canonical URL and `og:url` must exactly equal the production URL plus approved slug.
- Published articles require truthful `published` and `modified` ISO dates, Article schema, and a verified author.
- Every informative image requires a tracked asset, local file, dimensions, rights status, and useful alt text.
- Tool listicles and posts that highlight one or two tools or apps must show a real screenshot of each featured tool beside its section, from the vendor's public pages, a public demo or free plan, or the vendor's press kit. No mockups, AI images, or private account data. Record the source URL and capture date in `data/assets.json` and caption it with the tool name and capture month (`docs/EDITORIAL-QA.md`, check 12).
- Never commit secrets or generate SSH host keys dynamically. Use the pinned `SSH_KNOWN_HOSTS` environment secret.
- Do not edit `dist/`; it is deterministic output. Do not deploy around staging, checks, or production approval.
- Production requires every structured approval in `data/release.json` and its `launch_policy`: every required core, navigation, category, and legal page complete; valid production links and metadata; and at least `minimum_published_blogs` (currently 1) fully researched, fact-checked, published blog. The 20-item tracker plan is the editorial backlog, not a launch requirement; drafts stay out of production HTML, listings, sitemap, RSS, structured data, and internal links. After launch, publish up to two completed posts per day, of any type (owner decision 2026-10-15); every published item must pass all research, citation, content, SEO, and AI-language checks or the production deploy fails. Never replace approvals with prose edits or booleans alone.

## Completion report

Return: outcome; branch/commit; files and URLs changed; tracker record; research/evidence; checks and results; staging review; unresolved items; rollback ref; PR link.

## AI search and editorial workflow

@AGENTS.md

Use the repository rules above and the existing publication workflow. For research, writing, code and QA, use the applicable steps below. The examples are hypothetical. Keep commercial records, prospect data, contracts, screenshots of private reports and raw analytics outside this public repository.

### 1. Choose a reader decision

- Map one primary question and its follow-ups to a canonical URL. Inspect existing coverage and assigned topics first. Update a strong page when the task overlaps. Require a distinct decision and original evidence before proposing another page.
- Example: Which time tracker lets a small firm review captured work before invoicing? Show a redacted sample review flow, verify data handling and separate quoted pricing from estimates.
- Record the intended reader, market, comparison criteria, source dates, exclusions, first-hand evidence or clearly labelled desk research, next action and reviewer. Use primary references for current facts. Label hypotheses and leave missing numbers unknown.

### 2. Preserve evidence before changing a page

- Save the prior revision and record title, URL, answer, comparison structure, anchors, sources, citations and conversion baseline privately. Preserve useful sections and stable URLs. Correct errors promptly and record concurrent changes.
- For a repeatable sample, preselect five unbranded decision prompts per topic. Run each twice under comparable conditions when the platform permits. Log exact prompt, platform, mode, country, language, date, repeat, search activation, answer, cited URL, brand mention and supporting claim. Count valid runs and failures separately.
- Distinguish retrieval reported by a tool, visible citation, brand mention, referral and qualified lead. A cited guide does not establish that a listed vendor was recommended. Compare like samples over time. Never extrapolate sample percentages to all ChatGPT users or promise a placement will cause an AI result.

### 3. Implement the smallest useful improvement

- Put the answer, key conditions and relevant tradeoffs in accessible HTML. Explain the comparison method. Document a worked example, distinctive evidence or tested workflow. Add descriptive links within the approved site map. Preserve factual limits and original publication dates.
- For a sponsored entry, verify authorized scope and editorial fit before changing anything. Make the payment and any paid position clear before the first recommendation and at the listing. Label tables, shortlists and graphics consistently. Keep paid order separate from merit scores. Do not sell unqualified links or bundle an editorial citation with payment.
- Check all compensated anchors including buttons and linked images for a sponsored token in rel. Preserve noopener where applicable. Keep independently selected sources editorial. Never automatically classify every external link as paid. Reject unverifiable claims and invented testing.
- Keep search crawling, answer use and model training decisions separate. Preserve existing privacy controls, preview exclusions and release approvals. Do not change crawler policies, sponsor destinations, tracking or third-party integrations without scope to do so.

### 4. Verify and report

1. Inspect the rendered desktop and mobile page. Check that the disclosure precedes the first paid recommendation, including on narrow screens. Check destinations, media, headings, anchors, list order and count parity across visible copy, metadata and schema. Test the reader's next action.
2. For template changes add regression tests using an unpaid page, a mixed comparison and a paid image or CTA. Confirm that editorial links remain unchanged, paid links stay qualified, disclosures survive rendering and drafts remain excluded. Run the repository's prescribed checks without bypassing existing gates.
3. Return changed paths, check output, staging status, rollback revision and any missing evidence. Use PASS, REVISE, HOLD or NOT VERIFIED. Stop release for undisclosed compensation, inaccurate claims, broken destinations or failed required checks. Never infer an approval or report a live deployment from a commit.
4. After authorized release, check the live page, recheck access after seven days and review matched 28-day windows plus an unchanged comparator. Use repeated observations before expanding a topic. Report keep, revise, investigate or hold with reasons. No unsolicited outreach or client data publication.

References: [OpenAI crawler controls](https://developers.openai.com/api/docs/bots), [Google paid links](https://developers.google.com/search/docs/crawling-indexing/qualify-outbound-links), [FTC disclosure guidance](https://www.ftc.gov/business-guidance/resources/native-advertising-guide-businesses).

## Site-specific publishing checklist

@docs/SEARCH-PUBLISHING-SOP.md

## Working memory

Read `memory/MEMORY.md` at the start of each session. It holds the owner's standing rules, active priorities and open items. Update it when priorities change. Never store private or commercial data there; this repository is public.
