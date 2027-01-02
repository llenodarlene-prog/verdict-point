---
title: Legal Hold Software: How It Works and What to Test Before You Buy
seo_title: Legal Hold Software: How It Works and What to Test (2027)
description: Legal hold software for 2027: what it automates, what Rule 37(e) expects, how Microsoft Purview holds work, and a test plan to run before you buy.
slug: /legal-tech/legal-hold-software/
type: blog
schema: Article
draft: true
tracker_id: Blog:136
primary_keyword: legal hold software
cluster: Legal Tech
launch_silo: Legal Technology Adoption
silo_role: Supporting
approved_internal_links: /legal-tech/legal-technology-statistics/; /legal-tech/best-ediscovery-software/; /legal-tech/everlaw-ediscovery-document-review/; /legal-tech/everlaw-vs-relativity/
research_record: content/research/blog-136.json
ai_exceptions: 
ai_exception_reason: 
author: Darlene Aberin
published: 2027-01-04
modified: 2027-01-04
image: /assets/images/posts/legal-hold-software/featured-legal-hold-software-1600.jpg
image_alt: Desk with scales of justice and law books beneath floating document, checklist, folder and padlock shield icons
---

# Legal Hold Software: How It Works and What to Test Before You Buy

Legal hold software sends preservation notices to the people who may hold relevant information, tracks who acknowledged them, follows up with people who did not, and records when the hold is released. Some tools also place technical holds on mailboxes and file stores so data cannot be deleted. What the software cannot do is decide when the duty to preserve begins or what falls inside the hold. That stays with counsel.

This guide explains what legal hold software automates, what the federal rule on lost electronic data expects, how Microsoft's built-in holds work, and how to test a product before you sign. It is a buyer's guide, not a ranking. Verdict Point has not tested any legal hold product for this article.

## Key Takeaways

- **Legal hold software runs the notice process.** It handles issuing notices, acknowledgments, reminders, escalations and release.
- **Preservation and review are different jobs.** A hold keeps data from being lost. eDiscovery review sorts and examines it later.
- **Federal Rule 37(e) asks for reasonable steps, not perfection.** The 2015 committee note says so directly.
- **Microsoft Purview can hold data in place.** Microsoft says a new hold may take up to 24 hours to take effect.
- **Test the hard cases before buying.** Departed employees, collaboration tools and failed acknowledgments show whether a tool works.
- **Get pricing by line item.** Custodian counts, connectors, storage and support are often priced separately.

## What Legal Hold Software Does

Most products cover the same core workflow. The names vary, but the steps are consistent:

1. **Open a matter.** Record the case, the trigger date counsel chose and the scope of the hold.
2. **Identify custodians.** List the people and systems likely to hold relevant information.
3. **Issue the notice.** Send preservation instructions, often with a short questionnaire.
4. **Track acknowledgments.** Record who confirmed the notice and when.
5. **Remind and escalate.** Follow up with people who did not respond, then notify their managers.
6. **Apply technical holds.** Where the tool connects to email or file systems, suspend deletion for covered accounts.
7. **Update scope.** Reissue the notice when claims, people or dates change.
8. **Release.** Notify custodians when the hold ends and restore normal retention.

![Six-step legal hold workflow from preservation trigger and custodians to notices, verification, changes and release](/assets/images/posts/legal-hold-software/legal-hold-workflow-chart-1600.jpg "Verdict Point original process diagram. Not a vendor interface or legal advice.")

Microsoft's documentation for its eDiscovery (Premium) custodian communications tool describes this same structure. It lists issuance notices, reissuance notices when the scope changes, release notices, and scheduled reminders and escalations that can notify an unresponsive custodian and their manager.

The value of a dedicated tool is the record. A spreadsheet and email can send notices, but they make it hard to prove later who received which version, when they acknowledged it, and what happened when they did not.

## Legal Holds vs eDiscovery Review

A legal hold is about keeping potentially relevant information from being lost. Review platforms differ too, as the [Everlaw vs Relativity](/legal-tech/everlaw-vs-relativity/) comparison shows. eDiscovery review happens later, when collected material is searched, coded and prepared for production. The two connect, because a hold defines what is available to collect, but they are separate purchases in many firms and companies.

If your team is also comparing review platforms, see this comparison of [eDiscovery software](/legal-tech/best-ediscovery-software/). Review tools such as [Everlaw's collaborative review platform](/legal-tech/everlaw-ediscovery-document-review/) start where preservation ends. Buying a review platform does not by itself give you a defensible hold process.

## What Federal Rule 37(e) Expects

The legal backdrop for preservation in federal court is [Federal Rule of Civil Procedure 37(e)](https://www.law.cornell.edu/rules/frcp/rule_37). It applies when electronically stored information that should have been preserved in the anticipation or conduct of litigation is lost because a party failed to take reasonable steps to preserve it, and it cannot be restored or replaced through additional discovery.

The rule then sets two tiers:

| Finding | What the court may do |
|---|---|
| Prejudice to another party from the loss | Order measures no greater than necessary to cure the prejudice |
| Intent to deprive another party of the information's use | Presume the information was unfavorable, instruct the jury it may or must presume that, or dismiss the action or enter a default judgment |

The 2015 committee note adds two points that matter for software buyers. It says the rule recognizes that "reasonable steps" to preserve suffice, and that it "does not call for perfection." It also says the routine, good-faith operation of an electronic system is a relevant factor, although the prospect of litigation may call for intervening in that routine operation.

That last point is where legal hold software earns its keep. Suspending routine deletion for the right accounts, and documenting when and why you did it, is the kind of reasonable step the note describes. State courts can apply different preservation rules, so check the forum.

## How Microsoft 365 Holds Work

Many organizations already own some hold capability through Microsoft 365. Microsoft's [eDiscovery hold documentation](https://learn.microsoft.com/en-us/purview/ediscovery-create-holds) says a Purview eDiscovery (Premium) or (Standard) case can place holds on:

- Exchange mailboxes and OneDrive accounts of the people in the case.
- Mailboxes and sites associated with Microsoft Teams, Microsoft 365 groups and Viva Engage groups.

Microsoft describes two scoping choices. An infinite hold preserves all content in the chosen locations. A query-based hold preserves only content that matches a search query. You can also limit a hold to a date range. Content stays preserved until you remove the location from the hold or delete the hold.

Two details matter for planning. First, Microsoft says a new hold may take up to 24 hours to take effect, so an urgent hold should not wait until the end of the day. Second, Microsoft says it retired the classic eDiscovery experiences on August 31, 2025, so older internal guides that describe classic screens may be out of date.

Whether Microsoft's tools are enough depends on your licenses, your data sources and the notice workflow you need. Data outside Microsoft 365, such as a separate chat tool, a case management system or personal devices, needs its own plan.

## Where Holds Usually Fail

Holds rarely fail on the first notice. They fail at the edges. These are the cases to plan for:

- **Departed employees.** If offboarding deletes a mailbox or wipes a laptop before legal is told, the data can be gone. Tie offboarding to the hold list.
- **Collaboration tools.** Relevant discussion often happens in chat channels, not email. Confirm the hold reaches them.
- **Silent custodians.** A notice nobody acknowledged is weak evidence of a reasonable step. Reminders and escalations close that gap.
- **Scope drift.** New claims or new people can widen the hold. A reissued notice should record what changed.
- **Forgotten releases.** Holds that never end keep data longer than needed. Record who approved the release and when retention resumed.

Each of these is a process problem first and a software problem second. The tool should make the process visible, not replace it.

## A Test Plan to Run Before You Buy

Ask each vendor to run the same scenario in a demo or trial. Use fictional data only. Here is a simple version:

| Step | What to ask the vendor to show | What to record |
|---|---|---|
| 1 | Open a fictional matter with a trigger date and scope note | Whether the trigger reasoning is stored with the matter |
| 2 | Add three fictional custodians, one marked as departed | How the departed custodian's data is flagged and preserved |
| 3 | Issue a notice with a short questionnaire | Delivery record and version history |
| 4 | Leave one custodian unresponsive | Reminder timing and manager escalation |
| 5 | Widen the scope and reissue | Whether the record shows old and new scope |
| 6 | Place a technical hold on one mailbox and one chat source | Which connectors exist and how long the hold takes |
| 7 | Export the audit trail | Format, completeness and whether it is readable outside the tool |
| 8 | Release the hold | Release notice, approver and retention restoration |

If a demo only shows dashboards and never walks through the preservation chain, ask for the steps above before moving on. A good tool should make every step traceable to a person and a date.

### Questions for the Contract

Write the answers into the quote or order form, not just the sales notes:

- Where is data stored, and can you choose the region?
- Which connectors are included, and which cost extra?
- How are custodians counted for pricing?
- What happens to your data and audit trail if you cancel?
- What support and incident response terms apply?
- Who can see notices and questionnaire answers inside the tool?

Pricing for legal hold software is often quote-based. Record each line item separately: custodians or matters, connectors, storage, implementation, training and support. Do not compare two quotes until they cover the same scope.

## How Legal Hold Software Fits the Wider Tech Stack

Legal hold software usually sits between your email and file systems on one side and your review platform on the other. Adoption data for legal technology more broadly is collected in these [legal technology statistics](/legal-tech/legal-technology-statistics/), which show how unevenly firms and departments budget for tools.

For a small firm with a handful of matters a year, a careful manual process plus Microsoft 365 holds may be enough. For a company with frequent litigation, many custodians and several data sources, a dedicated tool usually pays for itself in time saved and in a cleaner record. The deciding factors are matter volume, custodian count, data sources and how often you need to prove what you did.

## The Bottom Line

Legal hold software automates the notice and tracking work that makes a preservation effort defensible. It does not decide when the duty to preserve begins or what it covers. Choose a tool by testing the hard cases, especially departed employees, chat data and silent custodians, and keep counsel in charge of scope, trigger and release.

## Frequently Asked Questions

### What is legal hold software?

Legal hold software manages the preservation process for a legal matter. It issues notices to custodians, records acknowledgments, sends reminders and escalations, applies or tracks technical holds, and records the release. It creates an audit trail that shows what was done and when.

### What triggers a legal hold?

The duty to preserve can arise when litigation is reasonably anticipated, not only when a suit is filed. When that point arrives depends on the facts and the governing law. Counsel should record the reasoning for the trigger date rather than assume a standard rule.

### How is a legal hold different from eDiscovery?

A legal hold keeps potentially relevant information from being lost. eDiscovery covers the later steps of collecting, reviewing and producing that information. The hold defines what is available for discovery, but the tools and the work are different.

### Can Microsoft 365 place a legal hold?

Yes. Microsoft says Purview eDiscovery cases can hold Exchange mailboxes, OneDrive accounts, and content tied to Teams, Microsoft 365 groups and Viva Engage groups. Holds can cover all content or only content matching a query, and may take up to 24 hours to take effect.

### Does Rule 37(e) require perfect preservation?

No. The 2015 committee note to Rule 37(e) says reasonable steps to preserve suffice and that the rule does not call for perfection. The harshest measures require a finding that a party intended to deprive another party of the information.

### Who should receive a legal hold notice?

Send it to people likely to hold relevant information, based on the scope of the matter. That can include current and former employees, contractors and the owners of key systems. Reassess the list as claims, roles and dates change.

### What happens when a custodian leaves?

Their accounts and devices should be preserved before offboarding deletes or reassigns them. Connect your offboarding checklist to the active hold list, and assign a clear owner across legal, HR and IT.

### Do legal holds cover chat and collaboration tools?

They should if relevant information lives there. Teams channels, chat apps and shared workspaces often hold key discussions. Confirm that your tool or platform can preserve each source you rely on.

### How much does legal hold software cost?

Pricing is usually quote-based and depends on custodians or matters, connectors, storage, implementation and support. Ask for each item on a separate line, and confirm what happens to your data if you cancel.

### When should a hold be released?

When counsel confirms the matter has ended and no other preservation duty covers the same data. Record who approved the release, which systems were affected, and when normal retention resumed.

## Resources

- [Federal Rule of Civil Procedure 37 and 2015 committee note, Cornell Legal Information Institute](https://www.law.cornell.edu/rules/frcp/rule_37)
- [Microsoft Learn: Create and manage eDiscovery holds](https://learn.microsoft.com/en-us/purview/ediscovery-create-holds)
- [Microsoft Learn: Custodian communications in eDiscovery (Premium)](https://learn.microsoft.com/en-us/purview/ediscovery-managing-custodian-communications)
