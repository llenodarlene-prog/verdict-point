# AGENTS.md — Verdict Point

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
- Use every approved launch target naturally and no unrelated launch-set links. Avoid mechanical anchors such as “click here,” “learn more,” “our guide,” “our page,” or “deep dive.”
- Use two or three reputable external links contextually before Resources. Put additional approved sources in Resources. Every cited URL must match a verified research source; Resources never substitutes for body citations.
- Preserve the real evidence year. Label estimates, forecasts, calculations, partial-year data, and sponsored studies.
- Never fabricate anecdotes, experience, testimonials, results, authors, credentials, contacts, prices, or claims.
- No em dashes. Target clear Grade 8–9 prose, short paragraphs, active voice, and varied sentence rhythm.
- High- and medium-severity repository AI kill-list entries are enforced. If a flagged term is technically necessary, add the exact term to the semicolon-separated `ai_exceptions` field and explain it in `ai_exception_reason`.

## Technical and deployment rules

- Canonical URL and `og:url` must exactly equal the production URL plus approved slug.
- Published articles require truthful `published` and `modified` ISO dates, Article schema, and a verified author.
- Every informative image requires a tracked asset, local file, dimensions, rights status, and useful alt text.
- Never commit secrets or generate SSH host keys dynamically. Use the pinned `SSH_KNOWN_HOSTS` environment secret.
- Do not edit `dist/`; it is deterministic output. Do not deploy around staging, checks, or production approval.
- Production requires every structured approval in `data/release.json` and its `launch_policy`: every required core, navigation, category, and legal page complete; valid production links and metadata; and at least `minimum_published_blogs` (currently 1) fully researched, fact-checked, published blog. The 20-item tracker plan is the editorial backlog, not a launch requirement; drafts stay out of production HTML, listings, sitemap, RSS, structured data, and internal links. After launch, publish up to two completed articles or blogs per day, alternating articles and blogs; every published item must pass all research, citation, content, SEO, and AI-language checks or the production deploy fails. Never replace approvals with prose edits or booleans alone.

## Completion report

Return: outcome; branch/commit; files and URLs changed; tracker record; research/evidence; checks and results; staging review; unresolved items; rollback ref; PR link.

## Search and sponsorship review for 2027 and beyond

Use this checklist for new pages, refreshes and template changes. Keep existing tracker, brand, evidence, link, testing and release requirements in force. Apply relevant checks to the changed material. Record unresolved conflicts for the owner.

### Site-specific review

Legal comparisons need a jurisdiction, current primary authority for legal claims and qualified review when giving legal guidance. Separate vendor assertions from observed behavior. For time tracking, explain how a lawyer reviews draft entries and what pricing requires a quote. Keep real client files out of demos. Check the first product mention as well as the comparison table for disclosure.

### Editorial and search checks

1. Identify the reader's decision, market, intended URL and next action. Check existing coverage before adding a URL. Answer the main question early, include the decisive conditions, and address genuine follow-ups in context. Reserve separate guides for distinct tasks.
2. Use Search Console when available. Filter Search results by question phrases, select a query and inspect Pages. Include fragments and local variants. Search queries do not reveal exact AI prompts. Use positions 11–20 as a research shortlist only. Add descriptive links from relevant pages within existing site rules.
3. Provide an original example, reproducible calculation, documented observation or attributed expert explanation. Keep key evidence readable outside images. Record sources, limitations and verification dates. Avoid generic city substitutions, repetitive location blocks and scaled pages with no added value.
4. Check volatile facts before release. Review pricing and promotions monthly, changing rules when announced, and evergreen examples quarterly as starting intervals. Preserve publication dates. Change visible revision dates, dateModified and sitemap lastmod only for meaningful changes. Date individual additions separately when the rest was not rechecked.
5. Keep useful FAQs accessible. Google retired FAQ rich results. Preserve required schema parity with visible text and existing tests. Avoid unnecessary markup or promises of search features or AI citations.

### Paid placement checks

- Confirm scope, position, term, destination and media against authorized records. Keep contracts, fees, private correspondence and renewal reminders outside source control.
- Disclose payment clearly before the first paid recommendation. Mark paid entries in the comparison table, shortlists and individual listing. A media caption alone is insufficient under this editorial standard. Explain when payment determined position. Remove conflicting independence claims and keep editorial assessments evidence-based.
- Set `rel="sponsored"` on compensated links, including paid images and buttons. Preserve other appropriate tokens. Google also accepts `nofollow` for paid links. Assess independently selected references separately. Decline paid ranking-credit promises, unrelated third-party pages designed to exploit site reputation, and hidden placements.
- Inspect rendered links and destinations. Reconcile order and counts in titles, metadata, navigation, diagrams, comparison rows, headings and structured data. Test anchors, media, disclosure visibility and next actions on desktop and mobile. Verify again after authorized deployment. Record actual go-live and agreed review or expiry dates privately.

### Technical review and measurement

- Check response status, rendered text, canonical, robots directives and headers, preview controls, internal links and sitemap eligibility by environment. Preserve staging exclusions. Distinguish search access, AI answer use and model training. Check Google Search controls, Google-Extended, OAI-SearchBot and GPTBot separately. For legacy Microsoft noarchive or nocache preferences, check the February–March 2027 transition guidance. Obtain owner approval before changing access.
- Verify announcements and actual rollout dates. Correct urgent errors promptly. For core update analysis, wait at least a full week after completion and compare with a pre-rollout week. For edits, use matched 28-day periods excluding release day where data permits. Flag seasonality, concurrent releases and unavailable data.
- Track clicks, impressions, total clicks divided by total impressions and qualified actions. Google AI results overlap Web totals. Report them separately. Use Insights query groups where available. Distinguish AI mentions, linked citations, accurate support, referrals and conversions. Log sampled prompts and denominators.
- Report checks performed, evidence, unresolved issues and next review date. Never report untested behavior as verified.

References: [Google spam policies](https://developers.google.com/search/docs/essentials/spam-policies), [paid links](https://developers.google.com/search/docs/crawling-indexing/qualify-outbound-links), [core updates](https://developers.google.com/search/docs/ranking/core-updates), [AI search](https://developers.google.com/search/docs/fundamentals/ai-optimization-guide), [AI reporting](https://support.google.com/webmasters/answer/16984139), [Microsoft controls](https://blogs.bing.com/search/2026/10/your-content-your-choice-clearer-preferences-for-training-and-grounding/), [OpenAI crawlers](https://developers.openai.com/api/docs/bots).

## Search publishing procedure

For content, template, sponsorship and search reviews, follow the [site-specific SEO, AEO and GEO procedure](docs/SEARCH-PUBLISHING-SOP.md). Keep existing site approvals and tests in force.
