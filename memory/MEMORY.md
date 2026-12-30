# Verdict Point working memory

Hot cache for Claude sessions. Read this before starting work. Full detail is in `memory/glossary.md` and `memory/projects/`. This repository is public: never store contracts, fees, client data, private emails, or credentials here.

## Owner and standing rules
- **Owner:** Darlene Aberin (site owner, author, final approver).
- **Release flow:** `feature/*` or `fix/*` branch → PR into `staging` → merge on green → release PR `staging` → `main`. Merging to `main` deploys production and needs the owner's explicit OK each time.
- **Checks before any PR:** `npm run verify` and `npm run release:check`. Never weaken a failing check.
- **Facts:** open every source live; owner-supplied screenshots, PDFs and pasted text count as sources. Never invent facts, testing, or reviews.
- **Writing:** no em dashes, AI kill-list enforced, no mechanical anchors, 2,000–2,500 words for posts.
- **Tracker controls** slug, SEO title, meta description and keyword. Changing them means updating `data/content-plan.json`, `data/launch-content-plan.json` and the research record `plan` together.
- **Modified dates** change only for material revisions.
- **Legal claims** need qualified legal review before production.

## Active priorities (as of 2026-12-30)
| Item | Status |
|---|---|
| Old-blog optimization brief (Dec 27, 2026) | Done and live 2026-12-30 (#268, release #269 at 1f5098b); 13 briefs left for owner (see project file) |
| January 2027 posts (blogs 130-160) | All 31 drafted and on staging (draft:true); research: 10 planned, 21 scaffolded (#267); owner QA and legal review pending |
| 2027 refresh blogs | Owner is writing; Claude checks, stages and releases them |
| New blogs from the brief | Paused until February 2027 |
| Rule 11 FAQ rewrite | Draft PR #214, on hold for qualified legal review |
| Legal AI blog (Blog 21) | Parked on `feature/blog-21-legal-ai` |
| Rechecks | 7-day check 2027-01-02; monthly citation review due 2027-01-08 |

## Content planning method
- Any new topic, cluster or refresh plan follows the owner's 2027 content mapping method in `.claude/skills/content-mapping/SKILL.md`: inventory and overlap check, keyword and intent research, five competitor reviews, information gaps, original assets, scoring /100, full research brief, owner review before drafting.

## Preferences
- Work continues in this session; finish open tasks before new blogs.
- Concise status reports with what is live, what is on staging, and what is blocked.
- Screenshots: clean, full header, no pop-ups; caption with tool name and capture month.
- Sponsored placements follow Editorial QA check 13 (Sixminute is the current sponsor, listed fifth in the time tracking guide).
