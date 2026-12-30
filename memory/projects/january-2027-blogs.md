# January 2027 blogs (owner package, December 28, 2026)

31 owner drafts. Owner decisions (2026-12-28): Claude rewrites and verifies; URLs drop the year (2027 lives in titles, schema, llms.txt and on-page text); overlaps with existing pages are checked before publishing; publish 2 per day (08:30 and 16:30) as each post passes; images and screenshots come from the owner later.

Package QA: 28 drafts need substantive rewriting; 25 are under 2,000 words; days 18, 19 and 25 were retargeted and are closest to ready.

## Status
| Day | Draft | Tracker | URL | Status |
|---|---|---|---|---|
| 18 | Corporate legal obligation register | Blog:130 | /legal-business/compliance-obligations-register/ | Draft in repo; text revised and verified; featured image installed (owner image 18); needs 5 competitor body audits in research record, then schedule |

## Publishing gate per post
Tracker records (content-plan, launch, interlinking) · 2 inbound links + pillar link · every source opened live · research record verified · featured image and any tool screenshots · `npm run verify` and `release:check` · draft false with published date and publish_time.

## Overlap checks pending
24 law clerk salary vs /legal/what-is-a-law-clerk/ · 31 legal fee agreements vs /law-firms/retainer-fee/ · 26 social media marketing vs /legal-marketing/law-firm-social-media-statistics/ · 06 website design vs /legal-marketing/law-firm-website-statistics/ · 08 lawyer job outlook vs /legal/how-many-lawyers-in-the-us/ · 20 bar exam pass rates vs /tools/ube-score-calculator/

Featured images: all 31 owner images (AI-generated illustrations, 1600x900) saved in `sources/jan-2027-featured-images/` with the owner manifest. Install each as `assets/images/posts/<slug>/featured-*-1600.jpg` plus 800 px, with an asset record and descriptive alt text. Never describe them as screenshots or real data.

## Progress log (2026-12-28)
- Day 18 → blog 130 /legal-business/compliance-obligations-register/ (PR #236, draft)
- Day 19 → blog 131 /law-firms/finding-an-expert-witness/ (PR #237, draft, stacked on #236)
- Day 25 → blog 132 /legal-business/legal-risk-management/ (PR #238, draft, stacked on #237)
- Visual evidence pack: original Verdict Point charts + manifest in sources/jan-2027-visual-evidence/. Third-party screenshots kept out of Git (rights unverified per owner's manifest); Cornell LII captures not used.
- Day 1 → blog 133 /legal-business/legal-industry-trends/ (PR #239, draft, stacked on #238). Clio Legal Trends page bot-blocked; Clio figures removed.
- Day 2 → blog 134 /law-firms/law-firm-business-plan/ (PR #240, draft, stacked). Tool pages cannot be approved link targets.
- Day 3 → blog 135 /legal/nextgen-bar-exam/ (PR #241, draft, stacked). Recheck NCBE adoption table before publishing.
- Day 4 → blog 136 /legal-tech/legal-hold-software/ (PR #242, draft, stacked). Owner draft was a template; fully rewritten.
- Day 5 → blog 137 /law-firms/legal-malpractice-insurance/ (PR #243, draft, stacked). Template draft; fully rewritten from Oregon PLF + TLI.
- Day 6 → blog 138 /legal-marketing/law-firm-website-design/ (PR #244, draft, stacked). Overlap with website statistics resolved: distinct.
- Day 7 → blog 139 /legal-business/legal-operations/ (PR #245, draft, stacked). Template draft; rewritten from CLOC pages.
- Day 8 → blog 140 /legal/lawyer-job-outlook/ (PR #246, draft, stacked). BLS www blocks bots; data.bls.gov projections table works.
- Day 9 → blog 141 /law-firms/law-firm-partnership-agreement/ (PR #247, draft, stacked). WA court rule PDFs work when ABA is blocked.
- Day 10 → blog 142 /legal-tech/ip-docketing-software/ (PR #248, draft, stacked). USPTO MPEP pages load fine.
- Day 11 → blog 143 /legal-marketing/attorney-advertising-rules/ (PR #249, draft, stacked). Florida Bar PDF and FTC now bot-blocked; WA RPC PDFs used.
- Day 12 → blog 144 /law-firms/litigation-funding/ (PR #250, draft, stacked). W.D. La. SO 1.75 text has no signing date; D. Del. PDF is scanned.
- Day 13 → blog 145 /law-firms/alternative-fee-arrangements/ (PR #251, draft, stacked).
- Day 14 → blog 146 /law-firms/legal-project-management/ (PR #252, draft, stacked).
- Day 15 → blog 147 /legal/paralegal-certification/ (PR #253, draft, stacked). 33,100/mo keyword. NFPA bot-blocked.
- Day 16 → blog 148 /legal-marketing/law-firm-newsletter/ (PR #254, draft, stacked). eCFR: use official API with --compressed; GovInfo for U.S. Code.
- Day 17 → blog 149 /law-firms/law-firm-valuation/ (PR #255, draft, stacked).
- Day 20 → blog 150 /legal/bar-exam-pass-rates/ (PR #256, draft, stacked). Overlap with UBE calculator resolved: distinct.
- Day 21 → blog 151 /legal-marketing/law-firm-business-development/ (PR #257, draft, stacked).
- Day 22 → blog 152 /law-firms/law-firm-mergers/ (PR #258, draft, stacked).
- Day 23 → blog 153 /legal-tech/attorney-client-privilege-ai/ (PR #259, draft, stacked). CA 2026 AI guidance, WA RPC 1.1/1.6/5.3, FRE 502.
- Day 24 → blog 154 /legal/law-clerk-salary/ (PR #260, draft, stacked). OSCAR, JSP 2026 tables (RUS, NY, DC), O*NET 23-1012. Overlap with blog-61 checked: salary intent distinct.
- Day 26 → blog 155 /legal-marketing/law-firm-social-media-marketing/ (PR #261, draft, stacked). WA RPC 7.1/7.3/1.6, 16 CFR 255. Overlap with article-7 and blog-143 checked: workflow intent distinct.
- Day 27 → blog 156 /law-firms/law-firm-financial-management/ (PR #262, draft, stacked). TR LFFI Q3 2026, WA RPC 1.15A, IRS Pub 538; owner chart. Overlap with article-9/10 checked.
- Day 28 → blog 157 /legal-tech/court-reporting-software/ (PR #263, draft, stacked). 28 USC 753, FRCP 28/30; owner workflow chart; vendor-neutral (no screenshots needed).
- Day 29 → blog 158 /legal/lawyer-burnout/ (PR #264, draft, stacked). Krill & Anker 2026 JAD (PubMed abstract), NC State Bar summary, WHO ICD-11; owner chart verified.
- Day 30 → blog 159 /law-firms/law-firm-management/ (PR #265, draft, stacked). WA RPC 5.1/1.3, TR LFFI, NC Bar summary; owner scorecard chart. Overlap with blog-156 checked.
- Day 31 → blog 160 /law-firms/legal-fee-agreement/ (PR pending, draft, stacked). WA RPC 1.5/1.2/1.16; owner clause chart. CA B&P 6148 Cloudflare-blocked, not used. JANUARY DRAFTING COMPLETE (31/31).
- All thirty-one still need competitor audits + claims/fact_check/qa before draft:false.
