---
title: "Law Firm Marketing Attribution: How to Track Leads to Signed Clients"
seo_title: "Law Firm Marketing Attribution: Leads to Signed Clients"
description: Set up law firm marketing attribution that ties ads, calls, and referrals to signed clients, using Google Ads and Analytics rules and a worked example.
slug: /legal-marketing/law-firm-marketing-attribution/
type: blog
schema: BlogPosting
draft: false
tracker_id: Blog:127
primary_keyword: law firm marketing attribution
cluster: Legal Marketing
launch_silo: Legal Marketing Measurement
silo_role: Supporting
approved_internal_links: /legal-marketing/law-firm-marketing-statistics/; /legal-marketing/law-firm-ppc/; /law-firms/law-firm-intake-process/; /legal-marketing/law-firm-newsletter/; /legal-marketing/law-firm-business-development/
research_record: content/research/blog-127.json
image: /assets/images/posts/law-firm-marketing-attribution/featured-lead-funnel-whiteboard-1600.jpg
image_alt: Two lawyers review a printed lead funnel while a whiteboard maps search, ads, referrals, and email into consultations and signed clients
author: Darlene Aberin
published: 2026-12-16
publish_time: 10:30
modified: 2026-12-16
---

# Law Firm Marketing Attribution: How to Track Leads to Signed Clients

Law firm marketing attribution connects each signed client back to the ads, searches, calls, and referrals that brought them in. Done well, it tells you which channels produce paying matters, including referral-driven [law firm business development](/legal-marketing/law-firm-business-development/), not just clicks. The core is simple: give every lead one ID, record where it came from, and follow it to a signed engagement.

This guide shows how to build that chain. It uses Google's current help pages, checked on December 14, 2026, and a worked funnel example you can copy.

## Key Takeaways

* **Google narrowed its models:** First click, linear, time decay, and position-based attribution are no longer supported in Google Ads. Last click and data-driven remain.
* **Conversion windows are short by default:** Google Ads applies a 30-day window unless you change it, with a range of 1 to 90 days.
* **Signed clients can flow back to ads:** Offline conversion imports let you send a later event, such as a signed contract, back to Google Ads.
* **Platforms disagree by design:** Google Ads, Analytics, call tracking, and your intake system each count different things.
* **One lead ID fixes most problems:** It stops one person from being counted as three leads.

## Why Your Dashboards Never Match

Every tool answers a different question.

* **Google Ads** counts ad clicks and the conversions it can link to them.
* **Google Analytics** counts website sessions and on-site key events.
* **Call tracking** counts phone calls.
* **Your intake system** counts contacts, consultations, and signed engagements.
* **Accounting** counts fees billed and collected.

Picture one person who clicks an ad on Monday, calls on Tuesday, comes back through an organic search on Thursday, and signs on Friday. Google Ads may credit the ad. Analytics may credit organic search. Call tracking logs a call. Each report is right on its own terms. None of them is the full story.

Law firm marketing attribution is the layer that joins those records into one timeline per lead.

## The Models Google Still Supports

Google simplified attribution in both of its main tools.

The [Google Ads attribution models page](https://support.google.com/google-ads/answer/6259715?hl=en) says: "The first click, linear, time decay, and position-based attribution models are no longer supported by Google." Conversion actions that used them "have been upgraded to use data-driven attribution." You can still choose last click. Data-driven "is the default attribution model for most conversion actions."

Google Analytics made the same change. Its [attribution help page](https://support.google.com/analytics/answer/10596866?hl=en) says those four models "are no longer available as of November 2023." Analytics now offers data-driven, paid and organic last click, and Google paid channels last click. It also notes that "All attribution models exclude direct visits from receiving attribution credit."

What this means for a firm: you can no longer get a first-touch report from Google tools alone. If you want to know what first introduced a client, you must record it yourself.

## Conversion Windows Can Hide Slow Signings

Legal clients often take weeks to decide. Google's conversion window page says Search campaigns get "a 30-day default window" if you do not change it. You can set it "anywhere from 1 to 90 days, depending on the source of conversions."

If your typical client signs 45 days after first contact, a 30-day window drops many of them from ad reports. Check your own lag from first contact to signing. Then set the window to cover it.

## Build the Lead Record First

Attribution starts in intake, not in Google. Each new contact should get one lead ID as early as possible. Then record these fields:

| Field | Where it comes from | Why you need it |
| --- | --- | --- |
| Lead ID | Intake system or CRM | Stops duplicates and ties every event together |
| First known source | Analytics, call tracking, or the client's answer | Shows what introduced the person |
| Most recent source | Analytics or call tracking | Shows what prompted contact |
| Campaign and GCLID | Ad click data | Ties spend to the lead |
| Qualified or not, and why | Intake staff | Measures lead quality |
| Consultation date | Calendar or intake system | Tracks the middle of the funnel |
| Signed date and matter ID | Practice management system | Confirms the outcome |
| Fee basis | Accounting | Values the matter |

Keep this record lean. A marketing report does not need case facts, diagnoses, or legal advice. Our [law firm intake process](/law-firms/law-firm-intake-process/) guide covers how to collect the intake fields without slowing down callers.

## A Worked Funnel Example

Here is an illustrative month. These numbers are for practice, not benchmarks.

| Channel | Inquiries | Qualified | Consultations | Signed |
| --- | --- | --- | --- | --- |
| Paid search | 80 | 30 | 15 | 6 |
| Organic search | 60 | 30 | 18 | 8 |
| Referrals | 20 | 16 | 12 | 6 |
| **Total** | **160** | **76** | **45** | **20** |

Now compute the rates, keeping each denominator clear:

* **Qualified rate:** 76 of 160 inquiries, or 47.5%.
* **Inquiry to signed:** 20 of 160, or 12.5%.
* **Consultation to signed:** 20 of 45, or 44.4%.

Paid search drew the most inquiries, but referrals signed 6 of 20, or 30%. Paid search signed 6 of 80, or 7.5%. Add spend and you can compute cost per signed client. If paid search cost $9,000 that month, its cost per signed client was $1,500.

## Send Signed Clients Back to Google Ads

Ad platforms learn from the conversions you report. If you only report form fills, automated bidding learns to buy form fills.

Google's offline conversion imports page explains the fix. You "measure what happens in the offline world after your ad results in a click or call." Google assigns each ad click a "Google Click ID (GCLID)." When a lead later converts "by signing a contract, for example, you give that GCLID back to Google Ads along with a few details."

That only works if you capture the GCLID. Google's [auto-tagging page](https://support.google.com/google-ads/answer/3095550?hl=en) says auto-tagging adds the GCLID to landing page URLs, and "Auto-tagging is also required for businesses that want to track offline conversions." Store the GCLID in a hidden form field and copy it into the lead record.

Google now steers new users to enhanced conversions for leads, which match on hashed contact data such as an email address. The same page notes that "Starting June 15, 2026," these uploads move to the Data Manager API. If an agency set up your imports through the older API, confirm they still run.

the [law firm PPC](/legal-marketing/law-firm-ppc/) walks through how signed-client data changes bidding and budget decisions.

## Count Calls Correctly

Many legal leads call. Google's call measurement page says it can count a call as a conversion "by analyzing call recordings using Google's AI" or "by counting calls that last longer than a minimum duration you set." Call recording analysis is "currently limited to calls where both parties are in the U.S. or Canada."

A long call is not a qualified lead. If your intake system already marks which calls became clients, Google suggests you "create an import calls conversion action instead." That ties the conversion to the outcome you care about. Check your state's call recording consent rules before you turn on recording.

## The Deduplication Rule

The most common attribution error is counting one person twice. A caller who later fills in a form becomes two leads unless you match them.

Set a written rule:

1. **Match on phone or email** within a set time window, such as 30 days.
2. **Send unclear matches to review.** Two people can share a family phone or office line.
3. **Keep the merged record's history,** so past reports stay reproducible.
4. **Never delete disqualified leads.** Record the reason instead: wrong state, wrong practice area, conflict, no response, or duplicate.

Owned channels need tracking too. Consistent links in a [law firm newsletter](/legal-marketing/law-firm-newsletter/) let you trace inquiries back to a specific issue.

Disqualified leads are useful data. A rise in out-of-area calls may point to a targeting error.

## Keep Two Source Fields

Referrals and word of mouth rarely show up in analytics. A client may say "my sister recommended you" while the tracking shows a paid search click. Both can be true. The sister named the firm, and the search found the phone number.

Store both:

* **Stated source:** what the client told intake.
* **Tracked source:** what your analytics and call tracking recorded.

A two-column report is more honest than forcing one answer.

## The Monthly Attribution Report

A useful monthly report shows, by channel:

1. Spend
2. Inquiries
3. Qualified inquiries
4. Consultations
5. Signed clients
6. Cost per qualified inquiry
7. Cost per signed client

Add a cohort view. Clients who sign in December may have first called in October. Reports by month of first contact and by month of signing answer different questions. Label which one you show.

Keep money terms separate. Forecast fees, billed fees, and collected fees are different numbers. Do not merge them into one unlabeled return figure. Contingency matters can take years to pay, so mark any value on them as an estimate.

Comparing your funnel rates with industry figures in our [law firm marketing statistics](/legal-marketing/law-firm-marketing-statistics/) can help you spot weak stages, as long as you match definitions.

## Test the System Every Month

Pick five clients who signed last month. Rebuild each timeline by hand: first contact, source, qualification, consultation, and engagement. Compare your hand-built timeline with the report. Note every missing field and every duplicate. Fix the process, not just the report.

This check takes about an hour. It is the best guard against a dashboard that looks precise but rests on bad data.

## Privacy and Vendor Access

Send ad platforms only what they need to match a conversion. Google's own pages describe matching on a GCLID or hashed contact data, not case details. Write down which fields you send, who can see them, and how long they are kept. Give agencies reporting access, not admin rights to your intake system. Ask your ethics counsel about any client data that leaves the firm.

## Common Law Firm Marketing Attribution Mistakes

Watch for these errors in your reports.

* **Crediting "direct" traffic.** Direct often means the source was lost, not that the person typed your URL.
* **Changing models mid-year.** Comparisons break when the rules change.
* **Ignoring offline channels.** Referrals, events, and print ads need manual source capture.
* **Reporting conversions as clients.** A form fill is not a signed engagement.
* **Skipping the review queue.** Automatic merges can join two different people who share a phone line.

## Start Small

A firm does not need every field on day one. Start with lead ID, first source, qualified status, and signed date. Add campaign IDs and GCLIDs once those four fields are reliable.

## Frequently Asked Questions

### What Is Law Firm Marketing Attribution?

It is the process of linking each signed client to the marketing touches that led to them, such as ads, searches, calls, and referrals. Law firm marketing attribution relies on one lead ID that follows the person from first contact to engagement.

### Which Attribution Model Should a Law Firm Use?

Google Ads now supports data-driven and last click models. Many firms use one of those for ad bidding and keep their own first-source field in the intake system. Pick one primary model and label it in every report.

### Why Do Google Ads Conversions Exceed Signed Cases?

The conversion may be a call, a form, or a booked consultation, not a signed matter. One person can also trigger several conversions. Importing signed outcomes narrows that gap.

### Can a Small Firm Track Attribution Without a CRM?

Yes. A shared spreadsheet with a lead ID, source fields, and dated outcomes works at low volume. Add version history and a deduplication rule as volume grows.

### How Long Should the Conversion Window Be?

Long enough to cover your usual time from first click to signing. Google Ads defaults to 30 days and allows up to 90 days for many sources.

### Does Law Firm Marketing Attribution Prove What Caused a Client to Sign?

No. Law firm marketing attribution shows which touches came before a signing. It cannot prove why a person chose your firm. Treat it as evidence for budget decisions, not proof of cause.

## Resources

* [Google Ads: About attribution models](https://support.google.com/google-ads/answer/6259715?hl=en)
* [Google Ads: About conversion windows](https://support.google.com/google-ads/answer/3123169?hl=en)
* [Google Ads: About offline conversion imports](https://support.google.com/google-ads/answer/2998031?hl=en)
* [Google Ads: About enhanced conversions for leads](https://support.google.com/google-ads/answer/15713840?hl=en)
* [Google Ads: About auto-tagging](https://support.google.com/google-ads/answer/3095550?hl=en)
* [Google Ads: Measure calls from ads](https://support.google.com/google-ads/answer/6095882?hl=en)
* [Google Analytics: Get started with attribution](https://support.google.com/analytics/answer/10596866?hl=en)
