---
title: "Legal eBilling Software: How Corporate Legal Departments Review Outside Counsel Invoices"
seo_title: "Legal eBilling Software for Corporate Legal Departments"
description: See how legal ebilling software checks outside counsel invoices against rates and guidelines, with Brightflag and Wolters Kluwer Passport features checked on official pages.
slug: /legal-tech/legal-ebilling-software/
type: blog
schema: BlogPosting
draft: false
tracker_id: Blog:123
primary_keyword: legal ebilling software
cluster: Legal Tech
launch_silo: Legal Technology Adoption
silo_role: Supporting
approved_internal_links: /legal-tech/legal-technology-statistics/; /legal-business/outside-counsel-guidelines/; /legal-tech/best-legal-billing-software/
research_record: content/research/blog-123.json
image: /assets/images/posts/legal-ebilling-software/featured-invoice-review-tablet-1600.jpg
image_alt: Reviewer marks a highlighted line on a printed law firm invoice next to a tablet showing an invoice review queue and a billing review checklist
author: Darlene Aberin
published: 2026-12-18
publish_time: 16:30
modified: 2026-12-18
---

# Legal eBilling Software: How Corporate Legal Departments Review Outside Counsel Invoices

Legal ebilling software lets a corporate legal department receive law firm invoices electronically, check every line against agreed rates and billing rules, and route approved bills to accounts payable. It is the receiving side of legal billing. Law firm billing software creates invoices. Legal ebilling software audits them.

This guide follows one invoice through the process, explains the LEDES and UTBMS standards, and shows what two vendors say their products do. Vendor claims were checked on their official pages and documents on December 14, 2026.

## Key Takeaways

* **It is a buyer's tool:** Legal ebilling software sits with the company paying the bills, not the firm sending them.
* **LEDES 1998B is the common format:** The LEDES site calls it "the most-widely used ebilling standard in the legal industry in the US," with 24 pipe-delimited fields.
* **Rules need codes:** UTBMS task and activity codes let systems test each time entry against billing guidelines.
* **Vendors now add AI review:** Brightflag says its AI reviews and classifies "every line item" of an invoice.
* **Not every firm sends LEDES:** Brightflag notes that international and boutique firms "often can't produce LEDES files," so PDF intake matters.

## Follow One Invoice From Upload to Payment

Here is the path a typical invoice takes.

1. **Matter setup.** The department opens a matter, approves the firm, lists approved timekeepers and rates, and sets a budget.
2. **Submission.** The firm uploads an electronic invoice, usually a LEDES file.
3. **Format check.** The system confirms the file is readable and complete.
4. **Rule check.** It compares each line to the approved rates, timekeepers, codes, dates, and billing guidelines.
5. **Review.** Flagged lines go to a reviewer, who accepts, reduces, or disputes them.
6. **Approval.** The right person approves the invoice, following set limits.
7. **Payment.** The approved total goes to accounts payable, with matter IDs intact.

Brightflag's own legal e-billing guide describes the same flow in five stages: "Submission." "Classification." "Review." "Approval." "Payment." It defines legal e-billing as "the electronic submission, review, approval, and payment of outside counsel invoices."

The system should keep the original invoice and a full log of changes. Reviewers should never overwrite a disputed line without a record.

## LEDES: The File Format

LEDES stands for Legal Electronic Data Exchange Standard. The LEDES Oversight Committee is a voluntary, not-for-profit group that maintains the standards. It was "First formed in 1995."

![LEDES 98BI format page on the LEDES Oversight Committee website](/assets/images/posts/legal-ebilling-software/ledes-98bi-screenshot-1600.jpg "LEDES 98BI format page, captured December 2026.")

Two formats come up most:

* **LEDES 1998B:** "an ASCII, pipe delimited format containing 24 fields." The LEDES 1998B page says "It is currently the most-widely used ebilling standard in the legal industry in the US."
* **LEDES 98BI:** The [international version](https://ledes.org/ledes-98bi-format/). Its current version, "ratified in January, 2020," has 52 fields.

The LEDES home page also notes that billing has grown harder. Tax authority rules and alternative fee deals have "significantly expanded the number of data points required in a legal ebill."

Ask each vendor which LEDES versions it accepts and how it handles a file with a missing matter ID or bad code.

## UTBMS: The Codes Inside the Invoice

UTBMS codes describe the work on each line. The UTBMS site says task codes give "a granular description of the service provided by area of law," activity codes "identify the specific service performed," and expense codes categorize costs.

Codes are what let software enforce rules. The site says coded entries let "receiving systems to electronically test invoice submissions, allowing for consistent enforcement of a law department's outside counsel billing guidelines."

Codes have limits. Brightflag's guide warns that "every attorney interprets them a little differently, which makes cross-firm comparison unreliable." Spot check how firms apply them.

## What the Software Should Catch

Brightflag's e-billing guide lists common problems bill review software flags:

1. "Rates above your agreed caps"
2. "Unapproved timekeepers"
3. "Block billing and vague narratives"
4. "Duplicate entries and non-compliant work"
5. "Expenses prohibited by your guidelines"
6. "Missing volume discounts"

Each of those depends on rules you write first. the [outside counsel guidelines](/legal-business/outside-counsel-guidelines/) covers how to write rules a system can test.

## Brightflag: AI Line Review and PDF Intake

Brightflag describes itself as legal spend management with e-billing and matter management. Its [bill review page](https://brightflag.com/legal-bill-review/) says its AI can "Review and classify every line item of their legal invoices" and "Flag work that isn't compliant with their outside counsel guidelines."

![Brightflag product tour dashboard listing open matters with vendors, task due dates, next events, and spend against budget, using sample data](/assets/images/posts/legal-ebilling-software/brightflag-screenshot-1600.jpg "Brightflag product tour page, captured December 2026.")

Two features stand out for busy teams:

* **Auto-approval:** Brightflag "can be configured to automatically approve legal invoices that meet specified criteria," such as invoices under $5,000 with no guideline violations, then route them to accounts payable.
* **Mixed formats:** It says it reviews invoices "in LEDES, PDF, or e-invoicing XML formats."

Brightflag cites a Forrester Total Economic Impact study "commissioned by Brightflag" that found "a 387% ROI over three years for a composite organization." That study was paid for by the vendor and models a composite company, so treat it as a sponsored estimate.

Brightflag does not publish dollar prices. Its FAQ says the price "is based on a fixed one-time implementation fee and an annual subscription," with the subscription "based on your annual outside counsel spend." The FAQ also says Brightflag is "SOC 1 Type 2 and SOC 2 Type 2 compliant."

## Wolters Kluwer Passport: Rules Enforced Inside Outlook

Wolters Kluwer's ELM Solutions sells Passport for enterprise legal management. Its [ELM Companion for Office brochure](https://assets.contenthub.wolterskluwer.com/api/public/content/fbaccac978104bbe82b7007a7b221711) describes invoice review inside Microsoft Office.

![Wolters Kluwer Passport ELM Companion brochure page listing key features for enterprise legal management](/assets/images/posts/legal-ebilling-software/wolters-kluwer-passport-screenshot-1600.jpg "Wolters Kluwer Passport ELM Companion brochure, captured December 2026.")

The brochure says users can "Review, approve, adjust, and reject invoices right in your inbox." They can "drill down to the line item, add comments, reason types." For each invoice they see the billing organization, matter, dates, "days in queue, invoice history, status, messages, and flags."

On rules, it says users "can assign panel timekeeper rates by role, and Passport automatically enforces panel billing guidelines during invoice review."

The brochure does not list prices. The current Passport product page adds that it "automatically catches billing errors and enforces compliance with outside counsel guidelines." It lists "Annual SOC 1 Type 2 and SOC 2 Type 2 audits" and ISO 27001:2022 certification. It also claims that teams pairing Passport with LegalVIEW BillAnalyzer "can save up to 10% on legal spend," which is a vendor estimate. A separate Wolters Kluwer brochure describes Intelligent Invoice Conversion for Passport and TyMetrix 360 clients. It converts PDF or paper invoices into LEDES files, "with our staff reviewing each invoice for accuracy," and returns them "in roughly 72 hours or less" to run through the billing rules.

## An Illustrative Invoice Audit

Here is a worked example of what a rule check finds. The numbers are illustrative.

A firm bills 32 hours at $350 an hour, or $11,200 in fees, plus $600 in expenses. The approved rate for that timekeeper is $325. Also, $200 of the expenses lacked required prior approval.

* **Rate variance:** 32 hours times $25 is $800.
* **Disputed expense:** $200.
* **Total disputed:** $1,000.
* **Undisputed amount:** $11,800 minus $1,000, or $10,800.

The system should show the firm each adjusted line and the reason code. That makes disputes faster and keeps the relationship clear.

## How This Differs From Law Firm Billing Software

A law firm's billing system tracks time, builds invoices, and exports LEDES files. If you are a firm choosing that kind of tool, the [legal billing software](/legal-tech/best-legal-billing-software/) covers the sending side.

Corporate legal ebilling software sits on the other end. It receives those files, applies the client's rules, and manages approvals. Many products bundle it with matter management, budgets, and vendor scorecards under the label enterprise legal management, or ELM.

## A Demo Test That Reveals Gaps

A polished dashboard tells you little. Send each vendor one test invoice that contains:

1. One timekeeper billed at the wrong rate
2. One duplicate line
3. One unapproved timekeeper
4. One entry dated outside the matter
5. One expense with no receipt
6. One clean line that should pass

Watch whether the system catches each problem, how the reviewer fixes it, and what the firm sees afterward.

## Compare Total Cost, Not Only the Subscription

Ask how the vendor prices: per user, per matter, per invoice, per firm, or by spend under management. Then add:

1. Setup and integration with your accounts payable system
2. Moving historical invoices
3. Writing and loading your billing rules
4. Training reviewers and onboarding firms
5. Security reviews
6. An export of all data when the contract ends

A low monthly price can hide a costly finance integration.

## Security and Access Controls

Each firm should see only its own matters. Finance may need payment data but not privileged notes. Ask about audit logs, access removal, data retention, and incident reporting. Put the answers in the contract.

The wider shift to cloud legal tools, tracked in our [legal technology statistics](/legal-tech/legal-technology-statistics/), makes these questions standard in procurement.

## What Each Team Needs From the System

Legal ebilling software serves several groups, and each needs something different.

* **In-house lawyers** need fast review of flagged lines and a view of spend against budget for their matters.
* **Legal operations** needs rule setup, firm onboarding, and reports across all firms.
* **Finance** needs accurate accruals, clean exports to accounts payable, and matching matter and vendor IDs.
* **Law firms** need clear reasons for every reduction and a simple way to appeal.

Include someone from each group in the demo. A system that delights legal operations but frustrates finance will create manual work at month end.

## Rolling Out Legal eBilling Software

A typical rollout follows a few steps.

1. **Load matters and firms.** Start with active matters and the firms that bill most.
2. **Load rates and timekeepers.** Each firm's approved rate card goes in before its first invoice.
3. **Write the rules.** Turn your outside counsel guidelines into checks the system can run.
4. **Onboard firms.** Send instructions, test files, and a contact for questions.
5. **Run in parallel.** For one or two billing cycles, compare system results with your old process.
6. **Tune the rules.** If a rule flags too many clean lines, rewrite it.

Expect the first few months to need extra review time. Track false flags so you know which rules to adjust.

## Accruals and Budget Tracking

Invoices often arrive months after work is done. That makes month-end accruals hard. Some legal ebilling software lets firms submit monthly estimates of unbilled work. Finance can then book accruals without waiting for invoices.

CLOC's financial management framework lists "Design an accrual and forecasting process that works for your team" and "Manage your eBilling accurately and efficiently" as goals for legal operations. Ask each vendor to show how it handles accruals, budget alerts, and forecast changes.

## Questions to Ask Every Vendor

1. Which LEDES versions and other formats do you accept?
2. Can firms submit PDF invoices, and how is the data extracted?
3. How are billing rules written, and who can change them?
4. Can invoices that pass all rules be approved automatically, and up to what amount?
5. How do firms see and appeal reductions?
6. What data can we export, in what format, if we leave?
7. Which security certifications do you hold, and can we see the reports?

## Signs You Need Legal eBilling Software

1. Reviewers check rates by hand against spreadsheets.
2. Invoices arrive by email in many formats.
3. Finance cannot match legal spend to matters.
4. Budget overruns surface only after the invoice arrives.
5. Nobody can say which firms follow your billing rules.

If several apply, a pilot is worth the time.

## Frequently Asked Questions

### What Is Legal eBilling Software?

Legal ebilling software is a system corporate legal departments use to receive, review, approve, and pay outside counsel invoices electronically. It checks each line against agreed rates and billing guidelines.

### Do Law Firms Have to Use LEDES?

Many corporate clients require it. Some platforms also accept PDFs. Brightflag says it reviews LEDES, PDF, and e-invoicing XML files.

### What Is the Difference Between LEDES 1998B and 98BI?

LEDES 1998B has 24 fields and is the most widely used US format. LEDES 98BI is the international version, with 52 fields in its current version.

### Does AI Invoice Review Replace Human Reviewers?

No. AI and rules catch routine problems faster. People still decide disputes, unusual matters, and contract questions.

### How Much Does Legal eBilling Software Cost?

Neither Brightflag nor Wolters Kluwer lists prices publicly. Ask for a quote that includes setup, integration, and data export.

### What Should a Legal eBilling Software Pilot Measure?

Measure how many invoices import cleanly, how many flags are false alarms, approval time, export errors, and reviewer workload. Compare legal ebilling software vendors on the same test invoices.

## Resources

* [LEDES Oversight Committee](https://ledes.org/)
* [LEDES 1998B format](https://ledes.org/ledes-98b-format/)
* [LEDES 98BI format](https://ledes.org/ledes-98bi-format/)
* [UTBMS](https://utbms.com/)
* [Brightflag: Legal E-Billing guide](https://brightflag.com/legal-e-billing/)
* [Brightflag: Legal Bill Review](https://brightflag.com/legal-bill-review/)
* [Brightflag](https://www.brightflag.com/)
* [Wolters Kluwer ELM Companion for Office brochure](https://assets.contenthub.wolterskluwer.com/api/public/content/fbaccac978104bbe82b7007a7b221711)
* [CLOC: Financial Management](https://cloc.org/cloc-core-12/financial-management-2/)
* [Brightflag FAQ](https://brightflag.com/brightflag-faq/)
* [Wolters Kluwer Intelligent Invoice Conversion brochure](https://assets.contenthub.wolterskluwer.com/api/public/content/a5ae87ec12f245958a95d0bad9df5a7b?v=7119e83d)
* [Wolters Kluwer Passport](https://www.wolterskluwer.com/en/solutions/enterprise-legal-management/passport)
