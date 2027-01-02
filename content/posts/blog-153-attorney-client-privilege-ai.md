---
title: Attorney-Client Privilege and AI: A 2027 Risk-Control Checklist
seo_title: Attorney-Client Privilege and AI: 2027 Risk Checklist
description: Attorney-client privilege and AI explained: confidentiality vs privilege, vendor terms, consent, agentic tools, FRE 502 waiver and an 8-step checklist.
slug: /legal-tech/attorney-client-privilege-ai/
type: blog
schema: Article
draft: true
tracker_id: Blog:153
primary_keyword: attorney-client privilege and ai
cluster: Legal Tech
launch_silo: Legal Technology Adoption
silo_role: Supporting
approved_internal_links: /legal-tech/legal-technology-statistics/; /legal-tech/ai-tools-for-lawyers/; /legal-tech/free-legal-ai/
research_record: content/research/blog-153.json
ai_exceptions: 
ai_exception_reason: 
author: Darlene Aberin
published: 2027-01-23
modified: 2027-01-23
image: /assets/images/posts/attorney-client-privilege-ai/featured-attorney-client-privilege-ai-1600.jpg
image_alt: A lawyer in glasses studies a monitor showing a padlock between two documents in a dim office
---

# Attorney-Client Privilege and AI: A 2027 Risk-Control Checklist

Attorney-client privilege and AI is really two questions in one. The first is an ethics question: did the lawyer make reasonable efforts to protect client information when using the tool? The second is an evidence question: if a dispute arises, will a court treat a communication as privileged, or find that it was waived? A vendor's "secure" label answers neither. The answer depends on the tool's terms, what was typed into it, who can see the output, and the law of the forum.

This checklist separates those questions and gives a practical control for each. It draws on the State Bar of California's 2026 practical guidance on generative AI, Washington's Rules of Professional Conduct as a worked example of the Model Rules approach, and Federal Rule of Evidence 502 on waiver. It is general information, not legal advice. Check the rules and opinions of your own jurisdiction before relying on any point here.

## Key Takeaways

- **Confidentiality and privilege are different.** The ethics duty covers all information relating to a representation. Privilege is a narrower evidence rule for confidential attorney-client communications.
- **Vendor terms matter.** California's guidance warns that AI products may use inputs to train or refine the AI, or share them with third parties.
- **Consent is the default safeguard.** California says lawyers should not input confidential client information into a tool that presents material risks, absent informed client consent.
- **Marketing claims are not enough.** California says reasonable efforts require more than reliance on generalized marketing assurances.
- **Agentic tools raise the stakes.** Tools with ongoing access to email, files or calendars need tighter access limits and human review before anything leaves the firm.
- **Waiver rules still apply.** FRE 502(b) protects inadvertent disclosures only when the holder took reasonable steps to prevent and fix them.
- **A federal court has ruled.** In United States v. Heppner (S.D.N.Y. 2026), a defendant's own Claude chats were held not privileged.

## Two Different Questions: Confidentiality and Privilege

Lawyers often use "privileged" and "confidential" as if they meant the same thing. For attorney-client privilege and AI, that habit causes mistakes.

The confidentiality duty is broad. Washington's RPC 1.6 says a lawyer "shall make reasonable efforts to prevent the inadvertent or unauthorized disclosure of, or unauthorized access to, information relating to the representation of a client." That covers far more than conversations with the client. It reaches information from any source, not just what the client said.

Privilege is narrower. FRE 502 defines attorney-client privilege as "the protection that applicable law provides for confidential attorney-client communications." It is a rule about what a court can compel a party to disclose. It can be lost through waiver, and whether a given disclosure waives it depends on the facts and the governing law.

So the two questions produce different risks:

| Question | Who decides | Typical AI risk | Main control |
|---|---|---|---|
| Did the lawyer protect client information? | Disciplinary authority, under the rules of professional conduct | Client facts entered into a tool that retains, trains on or shares inputs | Vendor review, data limits, informed consent |
| Is a communication still privileged? | A court, under the law of the forum | Privileged material shared outside the privilege, or a weak record of reasonable steps | Access controls, logs, clawback agreements and orders |

A tool can create an ethics problem with no privilege fight. A privilege dispute can arise even when the lawyer acted ethically. A sound approach to attorney-client privilege and AI covers both.

## What California's 2026 Guidance Says

The [State Bar of California's practical guidance](https://www.calbar.ca.gov/sites/default/files/portals/0/documents/ethics/Generative-AI-Practical-Guidance.pdf) is one of the most detailed public documents on this topic. The document says it was approved by the State Bar Board of Trustees on May 14, 2026, and that it replaces the original November 2023 version. It also says it addresses agentic AI at the request of the California Supreme Court.

It is guidance, not a binding rule, and it applies California's rules. Its reasoning still travels well because it maps AI use onto familiar duties. The key confidentiality points are:

1. **Inputs may not stay private.** The guidance says AI products "often utilize the information that is input by the user, including prompts and uploaded documents or resources, to further train or refine the AI," and might share it with third parties or use it for other purposes.
2. **Security still matters when training is off.** Even if a product does not use or share inputs, it "may lack reasonable or adequate security."
3. **Risk scales with access.** The guidance distinguishes an isolated prompt-based tool, a tool integrated with other applications and data, and an autonomous agent. The attorney's diligence and supervision "must correspond to the level of system access and autonomy."
4. **Consent is the baseline for risky tools.** As a general matter, an attorney "must not input any confidential information of the client into a generative AI solution that may present material risks to confidentiality or security, absent informed client consent."
5. **Read the paperwork.** Reasonable efforts may include reviewing terms of use, privacy policies or vendor documentation.

On agentic systems, the guidance goes further. It says an attorney must not deploy an agentic AI system in a way that permits autonomous external transmission of client information, including automated communications, filings or data transfers, "without appropriate safeguards and human review." It also warns that poorly configured agents may disclose information across different matters and "even expose privileged material."

## Competence: You Must Understand the Tool

Confidentiality failures often start as competence failures. AI is now built into research, review and practice tools, as the [legal technology statistics](/legal-tech/legal-technology-statistics/) show by source and year, so every lawyer needs to know where prompts are stored.

Washington's RPC 1.1 comment 8 says that to maintain competence, a lawyer should keep abreast of changes in the law and its practice, "including the benefits and risks associated with relevant technology." California's guidance describes two related duties. First, gain a reasonable understanding of the system's capabilities, data sources, limitations and material risks before using it for legal services. Second, review, verify and correct the output.

For attorney-client privilege and AI, this means a lawyer should know, before the first client prompt:

- Whether inputs are used to train or refine models, and whether that can be turned off by contract, not just by a settings toggle.
- How long prompts, uploads and outputs are retained, and whether they can be deleted.
- Who at the vendor, and which subprocessors, can access stored content.
- Whether the tool connects to firm systems, and which matters those connections can reach.
- What happens to data when the subscription ends.

If the terms, documentation or a qualified IT review cannot answer these, keep confidential client facts out.

## The Risk-Control Checklist

Use this checklist before a tool touches client matters, then again after major product updates. California's guidance says competence includes periodic reassessment because AI systems change over time through updates or model changes.

### 1. Classify the Task

Decide what information the task needs. Public legal research carries little confidentiality risk. A demand letter with client names, dates and settlement positions carries a lot. Many tasks need no client facts at all.

Be careful with "anonymized" prompts. A small town, an unusual injury and a named employer may still identify the client.

### 2. Review the Vendor Terms

Read the terms of use, privacy policy and any data processing agreement. Record answers to the five questions above, and keep a dated copy of the terms.

A comparison of [AI tools for lawyers](/legal-tech/ai-tools-for-lawyers/) can help narrow the field, but a shortlist is not a security review. Consumer tiers and enterprise tiers of the same product can have very different data terms, which is one reason [free legal AI](/legal-tech/free-legal-ai/) options need extra scrutiny before any client use.

### 3. Get Informed Consent When Risk Remains

Where material risk remains, California's baseline is informed client consent. Explain the tool, the data it will see and the risks, then record the consent. Also check the client's own instructions. California's guidance says an attorney must follow applicable client instructions or guidelines that restrict or limit AI use.

### 4. Limit Access for Integrated and Agentic Tools

Give each tool the least access it needs. An agent that reads every mailbox can mix information across clients. Restrict connections by matter where possible, and require human approval for anything sent outside the firm.

### 5. Control Who Sees the Output

Privilege problems often come from sharing, not generating. Keep AI outputs inside the same access controls as other privileged work, and keep privileged analysis out of shared workspaces and outside tools.

### 6. Keep a Record of Reasonable Steps

If privileged material leaks, the question becomes whether the firm took reasonable steps. Keep the vendor review, consent, access settings and training record. That file supports reasonable efforts under RPC 1.6 and reasonable steps under FRE 502.

### 7. Verify Before Use

California's guidance warns that outputs may be "false, misleading, fabricated, incomplete, or biased." Check every citation, quotation and fact before it reaches advice or a filing, and note who checked it.

### 8. Train and Supervise

California's guidance says managerial and supervisory attorneys should set clear AI policies and provide training, including on tools that act with limited or no real-time human direction. Washington's RPC 5.1 and 5.3 place similar supervisory duties on partners and managers.

## Waiver and Inadvertent Disclosure Under FRE 502

What if a privileged document goes somewhere it should not? In federal proceedings, [FRE 502](https://www.law.cornell.edu/rules/fre/rule_502) sets the rules.

Under Rule 502(b), a disclosure made in a federal proceeding or to a federal office or agency does not operate as a waiver if three conditions are met: the disclosure was inadvertent, the holder took reasonable steps to prevent disclosure, and the holder promptly took reasonable steps to rectify the error, including following FRCP 26(b)(5)(B) where applicable. Each condition is a fact question. An AI workflow with no access controls and no logs makes the second condition harder to prove.

Two other parts of the rule are useful in practice:

- **Rule 502(d) orders.** A federal court may order that privilege is not waived by disclosure connected with the litigation before it. The disclosure is then not a waiver in any other federal or state proceeding either. When AI-assisted review will process large volumes of documents, ask whether a 502(d) order fits the case.
- **Rule 502(e) agreements.** A clawback agreement between the parties binds only those parties unless a court order incorporates it.

State privilege law differs between jurisdictions. Whether sharing information with an AI vendor is itself a waiving disclosure depends on the facts and governing law. This guide does not answer it for any jurisdiction.

## A Federal Court Has Ruled: United States v. Heppner

The first written federal ruling on this question came in [United States v. Heppner](https://storage.courtlistener.com/recap/gov.uscourts.nysd.652137/gov.uscourts.nysd.652137.27.0.pdf), a criminal case in the Southern District of New York. In a memorandum filed February 17, 2026, Judge Jed S. Rakoff held that about thirty-one documents the defendant created with the consumer version of Claude were protected by neither the attorney-client privilege nor the work product doctrine.

The court gave three reasons on privilege. First, Claude is not an attorney, and the court said that "alone disposes" of the claim. Second, the exchanges were not confidential, because the platform's privacy policy allowed it to collect inputs and outputs, use them for training and disclose them to third parties. Third, the defendant did not use Claude to obtain legal advice. He acted on his own, and his lawyer "did not direct" him to run the searches. Sharing the outputs with counsel afterward did not make them privileged.

The opinion leaves one door open. The court said that had counsel directed the use, the tool "might arguably" have functioned like an agent working within the privilege. On work product, the documents failed because they were not prepared at counsel's direction.

For firms, the lesson matches the checklist above: keep client-facing AI use inside a lawyer-directed workflow, on tools whose terms do not allow training on or disclosure of inputs, and tell clients not to run their own matters through consumer chatbots. Other courts may reach different conclusions, so check the law of your forum.

## Worked Example: One Firm, Three Uses

Here is a hypothetical small firm with three proposed AI uses. The facts are invented to show how the checklist works.

| Use | Client data involved | Risk level | Controls applied |
|---|---|---|---|
| Summarizing a published appellate opinion | None | Low | Verify the summary against the opinion before citing it |
| Drafting a client letter from case notes | Names, dates, medical facts, settlement position | High | Enterprise tool with no training on inputs, retention limits confirmed in the contract, consent recorded, letter reviewed by the lawyer |
| An agent that triages the shared inbox | All matters, all clients | Highest | Access limited to intake folder, no automatic outbound replies, human approval for anything sent, monthly log review |

The first use involves no client information. The second may need consent, depending on vendor terms. The third needs the tightest limits because the agent sees everything, which matches California's point that diligence rises with access and autonomy.

If any answer in the vendor review is unknown, the correct entry is "unknown," and the high-risk uses wait. A guess about retention is not a reasonable effort.

## The Bottom Line

Treat attorney-client privilege and AI as two linked problems. On confidentiality, know what the tool does with data, limit what goes in, get informed consent where material risk remains and supervise the people using it. On privilege, keep AI output inside the privilege, record the reasonable steps you took, and use clawback agreements or 502(d) orders where the volume of review justifies them. Then recheck after every major product change.

## Frequently Asked Questions

### Does using AI waive attorney-client privilege?

Not automatically. It depends on the facts, the tool's terms and the governing law. Privilege can be lost when confidential communications reach people outside it, so limit access and keep AI output inside the engagement.

### Is attorney-client privilege and AI an ethics issue or an evidence issue?

Both. The ethics side asks whether the lawyer made reasonable efforts to protect client information under rules such as RPC 1.6. The evidence side asks whether a court will treat a communication as privileged. The two questions have different tests and different decision-makers.

### Do I need client consent to use AI?

It depends on the tool, the task and the jurisdiction. California's guidance makes informed consent the baseline when a tool presents material confidentiality risks. It also says a lawyer must consider telling the client about AI use and follow client instructions that limit it.

## Resources

- [State Bar of California, Practical Guidance for the Use of Generative Artificial Intelligence in the Practice of Law (approved May 14, 2026, PDF)](https://www.calbar.ca.gov/sites/default/files/portals/0/documents/ethics/Generative-AI-Practical-Guidance.pdf)
- [Washington RPC 1.6, Confidentiality of Information (PDF)](https://www.courts.wa.gov/court_rules/pdf/RPC/GA_RPC_01_06_00.pdf)
- [Washington RPC 1.1, Competence (PDF)](https://www.courts.wa.gov/court_rules/pdf/RPC/GA_RPC_01_01_00.pdf)
- [United States v. Heppner, No. 25 Cr. 503 (JSR), Memorandum (S.D.N.Y. Feb. 17, 2026), ECF No. 27 (PDF)](https://storage.courtlistener.com/recap/gov.uscourts.nysd.652137/gov.uscourts.nysd.652137.27.0.pdf)
- [Federal Rule of Evidence 502, Attorney-Client Privilege and Work Product; Limitations on Waiver (Cornell LII)](https://www.law.cornell.edu/rules/fre/rule_502)
