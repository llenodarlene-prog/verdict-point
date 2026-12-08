// Legal document generator. Assembles plain-English templates from the user's choices: a cease and desist letter or
// a bill of sale for personal property. It adds no legal advice; each template carries a review note.
import { clean, fmtDate, packDoc } from './doc-common.js';
export const RULES_VERSION = '2026-12-08';
const T = (s, n = 600) => clean(s, n);
const money = n => n.toLocaleString('en-US', { style: 'currency', currency: 'USD' });
const CD = { harassment: 'contacting, following, or harassing me', defamation: 'making false statements about me to others', ip: 'using my name, work, logo, or other content without permission', debt: 'contacting me about the debt described below in a way I object to', other: 'the conduct described below' };
export function compute(v = {}) {
  const from = T(v.fromName, 120), to = T(v.toName, 120), date = fmtDate(v.date);
  if (!from || !to) return { empty: 'Choose a document and enter both names to draft it.' };
  if (v.doc === 'bill-of-sale') {
    const item = T(v.item), price = v.price > 0 ? money(v.price) : '[price]';
    const sections = [['Bill of Sale', `This bill of sale is made on ${date} between ${from} (Seller) and ${to} (Buyer).`],
      ['Property', `The Seller sells to the Buyer the following property: ${item || '[describe the item, including any serial number or VIN]'}.`],
      ['Price', `The Buyer has paid the Seller ${price}, and the Seller acknowledges receipt of payment in full.`],
      ['Title', 'The Seller states that the Seller owns the property and has the right to sell it, and that it is free of liens and claims, except as written here: none.'],
      ['Condition', v.asIs ? 'The property is sold as is, with no warranties of any kind beyond the title statement above.' : 'The Seller describes the condition of the property as follows: [describe condition and any warranty].'],
      ['Signatures', `Seller: ${from} ____________________  Date: ________\nBuyer: ${to} ____________________  Date: ________`]];
    return packDoc('Bill of Sale', sections, 'Document drafted', ['Vehicles, boats, and some other property may need a state title transfer form or notarization. Check your state motor vehicle agency.', 'Review the template before use. It is not legal advice.'], 'Template: parties, property, price, title statement, condition, and signatures.');
  }
  const conduct = v.conduct === 'other' ? T(v.details) || CD.other : CD[v.conduct] || CD.other;
  const days = v.days > 0 ? Math.min(60, Math.floor(v.days)) : 10;
  const sections = [['Date and Parties', `${date}\n\nFrom: ${from}\nTo: ${to}`],
    ['Re: Cease and Desist', `I am writing to demand that you stop ${conduct}.`],
    ['Details', T(v.details) || '[Describe what happened, with dates.]'],
    ['Demand', `Please stop this conduct immediately and confirm in writing within ${days} days of the date of this letter that you have done so.`],
    ['Next Steps', 'If the conduct continues, I will consider the options available to me, which may include consulting a lawyer.'],
    ['Closing', `Sincerely,\n${from}`]];
  return packDoc('Cease and Desist Letter', sections, 'Document drafted', ['Keep a copy and send it in a way you can prove, such as certified mail.', 'Do not threaten criminal charges to gain an advantage, and talk to a lawyer before sending a letter about a legal claim. Review the template before use. It is not legal advice.'], 'Template: date, parties, conduct, details, demand with a response deadline, next steps, and signature.');
}
export const EXAMPLE = { doc: 'cease-desist', fromName: 'Jordan Lee', toName: 'Sam Rivera', conduct: 'harassment', details: 'Since March 3, you have sent me more than 20 unwanted messages after I asked you to stop.', days: '10', date: '2026-12-08' };
