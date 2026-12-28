import { cp, mkdir, readFile, readdir, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { createHash } from 'node:crypto';
import { escapeHtml, markdownToHtml, readContent } from './lib/content.mjs';
import { renderAbout } from './lib/about.mjs';
import { contactEmail, renderContact } from './lib/contact.mjs';
import { renderHome } from './lib/home.mjs';
import { renderHub } from './lib/hub.mjs';
import { renderFaqHub, validateFaq } from './lib/faq.mjs';
import { renderChart, resetCharts } from './lib/charts.mjs';
import { articleSchema, headMeta } from './lib/seo.mjs';
import { assertUniqueRoute, validateRedirects } from './lib/workflow.mjs';
import { isScheduled, publishMoment } from './lib/schedule.mjs';

const cwd = process.cwd();
const dist = path.join(cwd, 'dist');
const readJson = async file => JSON.parse(await readFile(file, 'utf8'));
const [site, nav, redirects, homeCopy, aboutCopy, hubCopy, contactCopy, footerCopy, assetList, chartData] = await Promise.all([
  readJson('data/site.json'), readJson('data/navigation.json'), readJson('data/redirects.json'), readJson('data/home-page.json'), readJson('data/about-page.json'), readJson('data/hub-pages.json'), readJson('data/contact-page.json'), readJson('data/footer.json'), readJson('data/assets.json'), readJson('data/charts.json')
]);
// Only verified, publishable authors with a profile page get a linked byline and Person entity.
const authorProfiles = Object.fromEntries(Object.values(await readJson('data/authors.json')).filter(author => author.verified === true && author.publishable === true && author.profile_slug).map(author => [author.name, { ...author, slug: author.profile_slug }]));
const buildEnv = process.env.BUILD_ENV || 'local';
const siteUrl = String(site.url).replace(/\/$/, '');
if (!/^https:\/\//.test(siteUrl)) throw new Error('SITE_URL must be an absolute HTTPS URL');
if (buildEnv === 'production' && process.env.SITE_URL && process.env.SITE_URL.replace(/\/$/, '') !== siteUrl) throw new Error('SITE_URL differs from approved tracker domain');
const indexable = buildEnv === 'production' && site.launch_status === 'ready';
const robots = indexable ? 'index,follow' : 'noindex,nofollow,noarchive';
// Google tag (GTM container) only on the production build, so staging and local previews never send analytics.
const GOOGLE_TAG_ID = 'GTM-TBHKHRXB';
// GA4 measurement ID, configured directly with gtag.js so data flows without a GA4 tag inside the GTM container.
// Do not also add a GA4 Google tag for this ID inside GTM, or page views are counted twice.
const GA4_MEASUREMENT_ID = 'G-ZZ3NJFL8GE';
// GA4 loads at once so every page view is counted. The GTM container (which holds no GA4 tag) loads after the page has
// finished loading, so its script no longer competes with the content for bandwidth on mobile.
const googleTag = indexable ? `<script async src="https://www.googletagmanager.com/gtag/js?id=${GA4_MEASUREMENT_ID}"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '${GA4_MEASUREMENT_ID}');
    window.addEventListener('load', function () {
      setTimeout(function () {
        dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
        var s = document.createElement('script'); s.async = true; s.src = 'https://www.googletagmanager.com/gtm.js?id=${GOOGLE_TAG_ID}';
        document.head.appendChild(s);
      }, 1500);
    });
  </script>` : '';

async function walk(dir) {
  const entries = await readdir(dir, { withFileTypes: true });
  return (await Promise.all(entries.map(entry => entry.isDirectory() ? walk(path.join(dir, entry.name)) : [path.join(dir, entry.name)]))).flat();
}
const replace = (template, values) => Object.entries(values).reduce((result, [key, value]) => result.replaceAll(`{{${key}}}`, String(value ?? '')), template);
const list = items => items.map(item => `<li><a href="${escapeHtml(item.url)}">${escapeHtml(item.label)}</a></li>`).join('');
const cleanSlug = slug => slug === '/' ? '' : slug.replace(/^\//, '').replace(/\/$/, '');
const canonical = slug => `${siteUrl}${slug === '/' ? '/' : `/${cleanSlug(slug)}/`}`;
const isoDate = value => value ? new Date(`${value}T00:00:00Z`).toISOString() : null;
const uniqueFonts = [...new Set(Object.values(site.fonts || {}).filter(Boolean))];
// Fonts are self-hosted (Inter and Playfair Display, SIL Open Font License, latin and latin-ext variable files) so the first
// paint does not wait on fonts.googleapis.com. The @font-face rules are inlined and the two latin files are preloaded.
const fontFaces = (await readFile('src/styles/fonts.css', 'utf8')).trim();
const fontLinks = `<link rel="preload" href="/assets/fonts/inter-latin.woff2" as="font" type="font/woff2" crossorigin><link rel="preload" href="/assets/fonts/playfair-display-latin.woff2" as="font" type="font/woff2" crossorigin><style>${fontFaces}</style>`;

function contentCards(items, heading) {
  if (!items.length) return `<section class="content-list"><h2>${escapeHtml(heading)}</h2><p>No published items are available yet.</p></section>`;
  return `<section class="content-list"><h2>${escapeHtml(heading)}</h2><div class="card-grid">${items.map(item => `<article class="content-card"><p class="eyebrow">${escapeHtml(item.type)}</p><h3><a href="${escapeHtml(item.slug)}">${escapeHtml(item.title)}</a></h3><p>${escapeHtml(item.description)}</p></article>`).join('')}</div></section>`;
}

await mkdir(dist, { recursive: true });
for (const folder of ['styles', 'scripts']) await cp(path.join('src', folder), path.join(dist, folder), { recursive: true });
// Source documentation (README files, notes, briefs) stays in the repository and is never deployed.
const sourceDocumentation = /\.(?:md|markdown|txt|docx?)$/i;
await cp('assets', path.join(dist, 'assets'), { recursive: true, filter: source => !sourceDocumentation.test(source) });
const [base, headerTemplate, footerTemplate] = await Promise.all([
  readFile('src/layouts/base.html', 'utf8'), readFile('src/partials/header.html', 'utf8'), readFile('src/partials/footer.html', 'utf8')
]);
// Footer columns come from the approved copy; any footer navigation link not already in a column (such as the sitemap) sits on the bottom line.
const footerColumnUrls = new Set(footerCopy.columns.flatMap(column => column.links.map(link => link.url)));
const footerColumns = footerCopy.columns.map(column => `<nav class="footer-column" aria-label="${escapeHtml(column.heading)}"><h2>${escapeHtml(column.heading)}</h2><ul>${list(column.links)}</ul></nav>`).join('');
const shared = {
  NAME: site.name, TAGLINE: site.tagline, YEAR: new Date().getUTCFullYear(), PRIMARY_NAV: list(nav.primary),
  FOOTER_NAV: list(nav.footer.filter(item => !footerColumnUrls.has(item.url))), FOOTER_COLUMNS: footerColumns,
  FOOTER_DESCRIPTION: escapeHtml(footerCopy.description), FOOTER_DISCLAIMER: escapeHtml(footerCopy.disclaimer)
};
// Stylesheet and script URLs carry a content hash, so a deploy never pairs new HTML with a cached old file.
const contentHash = async file => createHash('sha256').update(await readFile(file)).digest('hex').slice(0, 10);
const assetVersion = { css: await contentHash('src/styles/main.css'), js: await contentHash('src/scripts/main.js') };
// Interactive tools: a page names its tool in front matter (tool: billable-hours) and its body places the markup with a ```tool fence.
// The shared tools stylesheet and each module carry their own content hash, like main.css and main.js.
// Each tool has a pure core module and a UI module. The UI imports the core by a versioned URL, and its own
// version covers both files, so a deploy never mixes old and new formulas.
// Tabler icons (MIT, src/icons/tabler) are inlined as one hidden sprite on pages that use them. Only path
// elements with plain drawing commands are copied from each vendored file.
const iconDir = 'src/icons/tabler';
const iconPaths = {};
for (const file of (await readdir(iconDir)).filter(name => name.endsWith('.svg'))) {
  const paths = [...(await readFile(path.join(iconDir, file), 'utf8')).matchAll(/<path\b[^>]*\bd="([^"]+)"[^>]*\/>/g)]
    .filter(match => !/stroke="none"/.test(match[0]) && /^[MmLlHhVvCcSsQqTtAaZz0-9.,\s-]+$/.test(match[1])).map(match => `<path d="${match[1]}"/>`);
  if (!paths.length) throw new Error(`${file}: icon has no drawable paths`);
  iconPaths[file.replace(/\.svg$/, '')] = paths.join('');
}
const iconSprite = `<svg class="icon-sprite" width="0" height="0" aria-hidden="true" focusable="false" style="position:absolute">${Object.entries(iconPaths).map(([name, d]) => `<symbol id="ti-${name}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">${d}</symbol>`).join('')}</svg>`;
const iconTag = (name, className = 'ti') => { if (!iconPaths[name]) throw new Error(`unknown icon ${name}`); return `<svg class="${className}" aria-hidden="true" focusable="false"><use href="#ti-${name}"></use></svg>`; };
const withIcons = html => html.replace(/\{\{icon:([a-z0-9-]+)\}\}/g, (_, name) => iconTag(name));
const toolList = await readJson('data/tools.json');
for (const item of toolList) if (!iconPaths[item.icon]) throw new Error(`data/tools.json: unknown icon ${item.icon}`);
const toolCards = (text = 'all') => `<div class="tool-cards">${toolList.filter(item => String(text).trim() === 'all' || item.category === String(text).trim()).map(item => `<a class="tool-card" href="${escapeHtml(item.url)}"><span class="tool-card-icon">${iconTag(item.icon)}</span><span class="tool-card-cat">${escapeHtml(item.category)}</span><span class="tool-card-name">${escapeHtml(item.name)}</span><span class="tool-card-desc">${escapeHtml(item.description)}</span><span class="tool-card-go">${escapeHtml(item.task)} ${iconTag('arrow-right')}</span></a>`).join('')}</div>`;
const toolCss = `/styles/tools.css?v=${await contentHash('src/styles/tools.css')}`;
// Legal FAQ hub: answers come from data/legal-faq.json and render into the page HTML; the script only adds search and filters.
const legalFaq = await readJson('data/legal-faq.json');
validateFaq(legalFaq);
const faqHead = `<link rel="stylesheet" href="/styles/faq.css?v=${await contentHash('src/styles/faq.css')}">`;
const faqScript = `<script type="module" src="/scripts/legal-faq.js?v=${await contentHash('src/scripts/legal-faq.js')}"></script>`;
const app = name => ({ name, applicationCategory: 'BusinessApplication', operatingSystem: 'Any (runs in a web browser)', isAccessibleForFree: true });
const toolSpecs = { 'billable-hours': { partial: 'billable-hours-calculator', app: app('Billable Hours Calculator') }, 'legal-deadline': { partial: 'legal-deadline-calculator', app: app('Legal Deadline Calculator') },
  'judgment-interest': { partial: 'judgment-interest-calculator', app: app('Post-Judgment Interest Calculator') }, 'law-firm-kpi': { partial: 'law-firm-kpi-calculator', app: app('Law Firm KPI Calculator') },
  'law-firm-seo-roi': { partial: 'law-firm-seo-roi-calculator', app: app('Law Firm SEO ROI Calculator') },
  'legal-software-cost': { partial: 'legal-software-cost-calculator', app: app('Legal Software Cost Calculator') }, 'payment-processing-fee': { partial: 'payment-processing-fee-calculator', app: app('Law Firm Payment Processing Fee Calculator') },
  'ediscovery-cost': { partial: 'ediscovery-cost-calculator', app: app('eDiscovery Cost Calculator') }, 'contingency-fee': { partial: 'contingency-fee-calculator', app: app('Contingency Fee Calculator') },
  'lsat-score': { partial: 'lsat-score-calculator', app: { ...app('LSAT Score Calculator'), applicationCategory: 'EducationalApplication' } },
  'wrongful-termination': { partial: 'wrongful-termination-calculator', app: app('Wrongful Termination Settlement Calculator') },
  'car-accident': { partial: 'car-accident-calculator', app: app('Car Accident Settlement Calculator') },
  'probate-fee': { partial: 'probate-fee-calculator', app: app('Probate Attorney Fee Calculator') }, 'ppd': { partial: 'ppd-calculator', app: app('Impairment Rating Payout Calculator') }, 'workers-comp': { partial: 'workers-comp-calculator', app: app('Workers Comp Calculator') }, 'eeoc': { partial: 'eeoc-calculator', app: app('EEOC Settlement Calculator') }, 'firm-name': { partial: 'firm-name-calculator', app: app('Law Firm Name Generator') }, 'break-even': { partial: 'break-even-calculator', app: app('Law Firm Break-Even Calculator') }, 'demand-letter': { partial: 'demand-letter-calculator', app: app('Demand Letter Generator') }, 'dog-bite': { partial: 'dog-bite-calculator', app: app('Dog Bite Settlement Calculator') }, 'law-school-debt': { partial: 'law-school-debt-calculator', app: app('Law School Debt Calculator') }, 'marketing-cac': { partial: 'marketing-cac-calculator', app: app('Law Firm Client Acquisition Cost Calculator') }, 'nda': { partial: 'nda-calculator', app: app('NDA Generator') }, 'personal-injury': { partial: 'personal-injury-calculator', app: app('Personal Injury Settlement Calculator') }, 'scholarship': { partial: 'scholarship-calculator', app: app('Law School Scholarship Calculator') }, 'service-contract': { partial: 'service-contract-calculator', app: app('Service Contract Generator') }, 'wrongful-death': { partial: 'wrongful-death-calculator', app: app('Wrongful Death Settlement Calculator') }, 'privacy-policy': { partial: 'privacy-policy-calculator', app: app('App Privacy Policy Generator') }, 'statute-of-limitations': { partial: 'statute-of-limitations-calculator', app: app('Statute of Limitations Calculator') }, 'mmi': { partial: 'mmi-calculator', app: app('MMI Calculator') }, 'doc-review': { partial: 'doc-review-calculator', app: app('Document Review Cost Calculator') }, 'contract-review-cost': { partial: 'contract-review-cost-calculator', app: app('Contract Review Cost Calculator') }, 'legal-ai-savings': { partial: 'legal-ai-savings-calculator', app: app('Legal AI Savings Calculator') }, 'case-brief': { partial: 'case-brief-calculator', app: app('Case Brief Generator') }, 'legal-doc': { partial: 'legal-doc-calculator', app: app('Legal Document Generator') }, 'ube-score': { partial: 'ube-score-calculator', app: app('UBE Score Calculator') }, 'lawyer-salary': { partial: 'lawyer-salary-calculator', app: app('Lawyer Salary Comparison') }, 'pfas': { partial: 'pfas-calculator', app: app('PFAS Water and Claim Checker')  }, 'overtime': { partial: 'overtime-calculator', app: app('Overtime Calculator') }, 'garnishment': { partial: 'garnishment-calculator', app: app('Wage Garnishment Calculator') }, 'severance': { partial: 'severance-calculator', app: app('Severance Pay Calculator') }, 'llc-name': { partial: 'llc-name-calculator', app: app('LLC Name Generator') }, 'prejudgment': { partial: 'prejudgment-calculator', app: app('Prejudgment Interest Calculator') }, 'pain-suffering': { partial: 'pain-suffering-calculator', app: app('Pain and Suffering Calculator') } };
const tools = {};
for (const [id, spec] of Object.entries(toolSpecs)) {
  const coreVersion = await contentHash(`src/scripts/calculators/${id}-core.js`);
  const uiSource = await readFile(`src/scripts/calculators/${id}-ui.js`, 'utf8');
  const importPath = `from './${id}-core.js'`;
  if (!uiSource.includes(importPath)) throw new Error(`${id}-ui.js must import ./${id}-core.js`);
  await writeFile(path.join(dist, `scripts/calculators/${id}-ui.js`), uiSource.replace(importPath, `from './${id}-core.js?v=${coreVersion}'`));
  tools[id] = {
    markup: withIcons(await readFile(`src/partials/${spec.partial}.html`, 'utf8')), css: toolCss, app: spec.app,
    js: `/scripts/calculators/${id}-ui.js?v=${createHash('sha256').update(uiSource + coreVersion).digest('hex').slice(0, 10)}`,
    core: `/scripts/calculators/${id}-core.js?v=${coreVersion}`
  };
}
const header = replace(headerTemplate, shared);
// Images resolve through data/assets.json so every rendered image carries registered dimensions and alt guidance.
const assetFor = src => {
  const asset = assetList.find(item => item.path === src);
  return asset ? { path: asset.path, width: asset.width, height: asset.height, alt: asset.alt_guidance } : null;
};
const smallVariant = src => assetFor(src.replace(/-(1600|1200)\.jpg$/, '-800.jpg'));
function figure({ alt, src, caption }, { eager = false, className = 'post-figure' } = {}) {
  const asset = assetFor(src);
  if (!asset) throw new Error(`image ${src} is not registered in data/assets.json`);
  const small = smallVariant(src);
  const srcset = small && small.path !== src ? ` srcset="${escapeHtml(small.path)} 800w, ${escapeHtml(src)} ${asset.width}w" sizes="(max-width: 820px) 100vw, 820px"` : '';
  return `<figure class="${className}"><img src="${escapeHtml(src)}"${srcset} width="${asset.width}" height="${asset.height}" alt="${escapeHtml(alt || asset.alt)}" ${eager ? 'fetchpriority="high"' : 'loading="lazy"'} decoding="async">${caption ? `<figcaption>${escapeHtml(caption)}</figcaption>` : ''}</figure>`;
}
// A chart block holds a chart id from data/charts.json, so chart data never counts toward article word totals.
const chartBlock = block => {
  const id = block.trim();
  if (!chartData[id]) throw new Error(`chart "${id}" is not defined in data/charts.json`);
  return renderChart(JSON.stringify(chartData[id]));
};
const defaultShareImage = assetFor('/assets/brand/verdict-point-social.png');
const logoImage = assetFor('/assets/brand/verdict-point-icon.png');
const SITE_EMAIL = 'verdictpoint6@gmail.com';
const footer = replace(footerTemplate, { ...shared, SITE_EMAIL });
const sourceFiles = (await walk('content')).filter(file => file.endsWith('.md')).sort();
const parsed = [];
const sourceRoutes = new Map();
// Production omits drafts and posts scheduled after today; their routes are remembered so links to them can be unlinked below.
const excludedDraftRoutes = new Set();
const today = publishMoment();
for (const file of sourceFiles) {
  const { metadata, body } = await readContent(file);
  if ((metadata.draft === true || isScheduled(metadata, today)) && buildEnv === 'production') { if (metadata.slug) excludedDraftRoutes.add(metadata.slug); continue; }
  for (const field of ['title', 'description', 'slug', 'type']) if (!metadata[field]) throw new Error(`${file}: missing ${field}`);
  if (!/^\/(?:$|.*\/)$/.test(metadata.slug)) throw new Error(`${file}: slug must start and end with /`);
  assertUniqueRoute(metadata.slug, file, sourceRoutes);
  // Some tracker values keep their YAML quotes ("A: B"); pages show them without the outer quotes.
  for (const key of ['title', 'seo_title', 'description', 'image_alt']) if (typeof metadata[key] === 'string' && /^"[^"]*"$/.test(metadata[key])) metadata[key] = metadata[key].slice(1, -1);
  parsed.push({ ...metadata, body, source: file, article: ['article', 'blog'].includes(String(metadata.type).toLowerCase()) });
}
const publishedPosts = parsed.filter(page => page.article && page.draft !== true).sort((a, b) => String(b.modified || b.published).localeCompare(String(a.modified || a.published)));
// Listing cards show each post's registered featured image at its small size.
for (const post of publishedPosts) {
  const thumb = post.image ? (smallVariant(post.image) || assetFor(post.image)) : null;
  post.card_image = thumb ? { src: thumb.path, width: thumb.width, height: thumb.height, alt: post.image_alt || thumb.alt } : null;
}
const pages = [];
const markdownPages = [];
for (const page of parsed) {
  const { body, source, article, ...metadata } = page;
  const url = canonical(metadata.slug);
  if (article && metadata.draft !== true) for (const field of ['published', 'modified', 'author']) if (!metadata[field]) throw new Error(`${source}: published content missing ${field}`);
  const featured = metadata.image ? assetFor(metadata.image) : null;
  if (metadata.image && !featured) throw new Error(`${source}: featured image ${metadata.image} is not registered in data/assets.json`);
  // A page outside the menu can name its parent section in front matter (parent: /tools/, parent_label: Tools) for its breadcrumb.
  const hub = nav.primary.find(item => item.url !== '/' && metadata.slug.startsWith(item.url)) || (metadata.parent && metadata.parent !== metadata.slug ? { url: metadata.parent, label: metadata.parent_label || metadata.parent } : null);
  const crumbs = [{ name: 'Home', url: `${siteUrl}/` }, ...(hub && hub.url !== metadata.slug ? [{ name: hub.label, url: canonical(hub.url) }] : []), { name: metadata.title, url }];
  const schema = article ? articleSchema({ metadata, url, site, siteUrl, image: featured, body, crumbs, logo: logoImage, hubUrl: hub && hub.url !== metadata.slug ? canonical(hub.url) : null }) : {
    '@context': 'https://schema.org',
    '@graph': [
      {
        '@type': 'Organization', '@id': `${siteUrl}/#organization`, name: site.name, url: `${siteUrl}/`,
        email: SITE_EMAIL, contactPoint: { '@type': 'ContactPoint', contactType: 'editorial', email: SITE_EMAIL, url: `${siteUrl}/contact/` }, address: { '@type': 'PostalAddress', addressRegion: 'Albay', addressCountry: 'PH' }, sameAs: ['https://www.linkedin.com/company/verdict-point/'],
        ...(logoImage ? { logo: { '@type': 'ImageObject', url: `${siteUrl}${logoImage.path}`, width: logoImage.width, height: logoImage.height } } : {})
      },
      { '@type': 'WebSite', '@id': `${siteUrl}/#website`, name: site.name, url: `${siteUrl}/`, publisher: { '@id': `${siteUrl}/#organization` }, inLanguage: site.locale || 'en-US' },
      {
        '@type': metadata.schema || 'WebPage', '@id': `${url}#webpage`, name: metadata.title, description: metadata.description,
        url, isPartOf: { '@id': `${siteUrl}/#website` }, inLanguage: site.locale || 'en-US',
        ...(metadata.slug !== '/' ? { breadcrumb: { '@id': `${url}#breadcrumb` } } : {}),
        // A topic hub names every live post in its silo; drafts and scheduled posts join on their publish date.
        ...(metadata.schema === 'CollectionPage' ? { hasPart: publishedPosts.filter(post => post.slug.startsWith(metadata.slug)).map(post => ({ '@id': `${canonical(post.slug)}#article` })) } : {})
      },
      ...(metadata.slug !== '/' ? [{ '@type': 'BreadcrumbList', '@id': `${url}#breadcrumb`, itemListElement: crumbs.map((crumb, i) => ({ '@type': 'ListItem', position: i + 1, name: crumb.name, item: crumb.url })) }] : [])
    ]
  };
  // A named author with a profile becomes one Person entity, shared by the profile page and every post's byline schema.
  const profile = authorProfiles[metadata.author_profile || metadata.author];
  if (profile) {
    const person = {
      '@type': 'Person', '@id': `${canonical(profile.slug)}#person`, name: metadata.author_profile || metadata.author, url: canonical(profile.slug),
      jobTitle: profile.job_title, description: profile.description, worksFor: { '@id': `${siteUrl}/#organization` },
      ...(profile.image ? { image: `${siteUrl}${profile.image}` } : {}), ...(profile.email ? { email: `mailto:${profile.email}` } : {}),
      ...(profile.home_location ? { homeLocation: { '@type': 'Place', name: profile.home_location } } : {}), ...(profile.knows_about ? { knowsAbout: profile.knows_about } : {}),
      ...(Array.isArray(profile.same_as) && profile.same_as.length ? { sameAs: profile.same_as } : {})
    };
    const graph = schema['@graph'];
    if (article) graph.find(entity => entity['@id'] === `${url}#article`).author = { '@id': person['@id'] };
    else graph.find(entity => entity['@id'] === `${url}#webpage`).mainEntity = { '@id': person['@id'] };
    graph.push(person);
  }
  // Designed pages render from approved copy files; everything else renders from Markdown.
  const designed = article ? null : { home: () => renderHome(homeCopy, publishedPosts, nav, { chart: chartBlock }), about: () => renderAbout(aboutCopy),
    contact: () => renderContact(contactCopy, contactEmail(body, source)),
    hub: () => {
      const hub = hubCopy.hubs[metadata.slug];
      if (!hub) throw new Error(`${source}: no approved hub copy for ${metadata.slug} in data/hub-pages.json`);
      return renderHub(hub, hubCopy.shared, publishedPosts.filter(post => post.slug.startsWith(metadata.slug)), nav,
        { slug: metadata.slug, chart: chartBlock, allPosts: publishedPosts, sections: homeCopy.coverage.cards, closing: homeCopy.closing });
    } }[metadata.template];
  const tool = metadata.tool ? tools[metadata.tool] : null;
  if (metadata.tool && !tool) throw new Error(`${source}: unknown tool ${metadata.tool}`);
  if (tool) schema['@graph'].push({ '@type': 'WebApplication', '@id': `${url}#app`, url, ...tool.app, publisher: { '@id': `${siteUrl}/#organization` }, isPartOf: { '@id': `${url}#webpage` } });
  resetCharts();
  let renderedBody = designed ? designed() : markdownToHtml(body, { chart: chartBlock, image: figure, blocks: { ...(tool ? { tool: () => tool.markup } : {}), toolcards: toolCards, faqhub: text => renderFaqHub(legalFaq, name => iconTag(name), text.trim() === 'all' ? '' : text.trim()) } });
  // Pages that opt in show the same breadcrumb trail as posts.
  if (!article && metadata.breadcrumb === true) renderedBody = `<nav class="breadcrumb" aria-label="Breadcrumb"><ol>${crumbs.map((crumb, i) => i < crumbs.length - 1 ? `<li><a href="${escapeHtml(crumb.url.replace(siteUrl, '') || '/')}">${escapeHtml(crumb.name)}</a></li>` : `<li aria-current="page">${escapeHtml(crumb.name)}</li>`).join('')}</ol></nav>` + renderedBody;
  if (article) {
    // Posts open with a breadcrumb trail, then the H1, then the featured image.
    const trail = `<nav class="breadcrumb" aria-label="Breadcrumb"><ol>${crumbs.map((crumb, i) => i < crumbs.length - 1 ? `<li><a href="${escapeHtml(crumb.url.replace(siteUrl, '') || '/')}">${escapeHtml(crumb.name)}</a></li>` : `<li aria-current="page">${escapeHtml(crumb.name)}</li>`).join('')}</ol></nav>`;
    renderedBody = trail + renderedBody;
    if (featured) renderedBody = renderedBody.replace(/(<\/h1>)/, `$1${figure({ alt: metadata.image_alt || featured.alt, src: featured.path, caption: '' }, { eager: true, className: 'post-featured' })}`);
    // The byline names the verified author, links to their profile, and shows the last update.
    const updated = [metadata.modified, metadata.published].filter(Boolean).sort().at(-1); // never show a date before the publish date
    const byline = `<p class="byline">By ${profile ? `<a href="${escapeHtml(profile.slug)}" rel="author">${escapeHtml(metadata.author)}</a>` : escapeHtml(metadata.author || site.name)}${updated ? ` <span aria-hidden="true">·</span> Updated <time datetime="${escapeHtml(updated)}">${escapeHtml(new Date(`${updated}T00:00:00Z`).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric', timeZone: 'UTC' }))}</time>` : ''}</p>`;
    renderedBody = renderedBody.replace(/(<\/h1>)/, `$1${byline}`);
  }
  if (!designed && !article && metadata.slug === '/') renderedBody += contentCards(publishedPosts.slice(0, 12), 'Latest Research');
  else if (!designed && !article && metadata.schema === 'CollectionPage') renderedBody += contentCards(publishedPosts.filter(post => post.slug.startsWith(metadata.slug)), 'Published Coverage');
  // A link to an unpublished draft becomes plain text in production; it turns back into a link once that item publishes.
  if (excludedDraftRoutes.size) renderedBody = renderedBody.replace(/<a href="(\/[^"#?]*)(?:[#?][^"]*)?"[^>]*>([\s\S]*?)<\/a>/g, (link, href, text) => excludedDraftRoutes.has(href) ? `<span class="pending-link">${text}</span>` : link);
  const title = metadata.seo_title || metadata.title;
  // An approved SEO title that already names the brand is used as written, without a repeated suffix.
  // The brand suffix is added only when the full title stays within 60 characters, so search results do not truncate it.
  const fullTitle = title.includes(site.name) || `${title} | ${site.name}`.length > 60 ? title : `${title} | ${site.name}`;
  const html = replace(base, {
    GOOGLE_TAG: googleTag, LANG: site.locale || 'en-US', TITLE: escapeHtml(fullTitle), DESCRIPTION: escapeHtml(metadata.description), ROBOTS: metadata.noindex === true ? 'noindex,nofollow' : robots,
    CANONICAL: url, OG_TYPE: article ? 'article' : 'website', SCHEMA: JSON.stringify(schema).replaceAll('<', '\\u003c'), FONT_LINKS: fontLinks, CSS_VERSION: assetVersion.css, JS_VERSION: assetVersion.js,
    PAGE_HEAD: tool ? `<link rel="stylesheet" href="${tool.css}"><link rel="modulepreload" href="${tool.core}">` : metadata.tools_hub === true ? `<link rel="stylesheet" href="${toolCss}">` : metadata.faq_hub === true ? faqHead : '', PAGE_SCRIPTS: (tool || metadata.tools_hub === true || metadata.faq_hub === true ? iconSprite : '') + (tool ? `<script type="module" src="${tool.js}"></script>` : metadata.faq_hub === true ? faqScript : ''),
    ARTICLE_META: (metadata.draft !== true && metadata.noindex !== true ? `<link rel="alternate" type="text/markdown" href="${metadata.slug}index.md">` : '') + headMeta({ metadata, site, siteUrl, image: featured || defaultShareImage, article }),
    HEADER: header, FOOTER: footer, CONTENT: designed ? `<div class="home" data-page-slug="${escapeHtml(metadata.slug)}">${renderedBody}</div>` : `<article class="shell prose" data-page-slug="${escapeHtml(metadata.slug)}">${renderedBody}</article>`
  });
  const target = metadata.slug === '/' ? path.join(dist, 'index.html') : path.join(dist, cleanSlug(metadata.slug), 'index.html');
  await mkdir(path.dirname(target), { recursive: true });
  await writeFile(target, html);
  // Agents that send Accept: text/markdown get this copy (see .htaccess). The home page uses llms.txt instead.
  if (!designed && metadata.draft !== true && metadata.noindex !== true && !isScheduled(metadata, today) && metadata.slug !== '/404/') {
    // Links to posts that are not live yet become plain text, and every copy ends with the site disclaimer.
    const mdBody = body.trim().replace(/\[([^\]]+)\]\((\/[^)\s#?]*)[^)]*\)/g, (link, text, href) => excludedDraftRoutes.has(href) ? text : link);
    await writeFile(path.join(path.dirname(target), 'index.md'), `${/^# /.test(mdBody) ? '' : `# ${metadata.title}\n\n`}> ${metadata.description}\n\nCanonical: ${url}\n\n${mdBody}\n\n---\n\n${footerCopy.disclaimer}\n`);
    markdownPages.push({ ...metadata, body, url, article });
  }
  pages.push({ ...metadata, source, url, article });
}

const indexed = pages.filter(page => page.noindex !== true && page.draft !== true);
const sitemap = indexed.map(page => `  <url><loc>${page.url}</loc>${page.modified || page.published ? `<lastmod>${escapeHtml(page.modified || page.published)}</lastmod>` : ''}</url>`).join('\n');
await writeFile(path.join(dist, 'sitemap.xml'), `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${sitemap}\n</urlset>\n`);
const posts = indexed.filter(page => page.article).sort((a, b) => String(b.modified).localeCompare(String(a.modified)));
const updated = isoDate(posts[0]?.modified || posts[0]?.published) || site.source_modified || '2026-09-22T00:00:00Z';
await writeFile(path.join(dist, 'feed.xml'), `<?xml version="1.0" encoding="UTF-8"?>\n<feed xmlns="http://www.w3.org/2005/Atom"><title>${escapeHtml(site.name)}</title><id>${siteUrl}/</id><link href="${siteUrl}/feed.xml" rel="self"/><updated>${updated}</updated>${posts.slice(0, 20).map(page => `<entry><title>${escapeHtml(page.title)}</title><id>${page.url}</id><link href="${page.url}"/><updated>${isoDate(page.modified || page.published)}</updated></entry>`).join('')}</feed>\n`);
// llms.txt lists the same live posts as the sitemap, grouped by topic hub, so answer engines can find each silo.
const hubSlugs = new Set(indexed.filter(page => page.schema === 'CollectionPage').map(page => page.slug));
const hubNav = nav.primary.filter(item => hubSlugs.has(item.url));
const llmsSections = hubNav.map(item => ({ item, posts: posts.filter(page => page.slug.startsWith(item.url)) })).filter(section => section.posts.length);
const keyPages = indexed.filter(page => !page.article && page.slug !== '/' && page.schema !== 'CollectionPage');
await writeFile(path.join(dist, 'llms.txt'), [`# ${site.name}`, '', `> ${site.tagline}`, '',
  '## Topic Hubs', ...hubNav.map(item => `- [${item.label}](${canonical(item.url)})`), '',
  ...llmsSections.flatMap(({ item, posts: items }) => [`## ${item.label}`, ...items.map(page => `- [${page.title}](${page.url}): ${page.description}`), '']),
  '## About', ...keyPages.map(page => `- [${page.title}](${page.url})`), ''].join('\n'));
await writeFile(path.join(dist, 'index.md'), await readFile(path.join(dist, 'llms.txt'), 'utf8'));
// MCP server (read-only): the shared PHP kit in mcp/, this site's search data, and its Server Card.
const mcpConfig = JSON.parse(await readFile('data/mcp.json', 'utf8'));
{
  const sectionOf = slug => nav.primary.find(item => item.url !== '/' && slug.startsWith(item.url))?.label || 'General';
  const articles = markdownPages.map(page => ({
    title: page.title, url: page.url, path: page.slug, section: sectionOf(page.slug), type: page.article ? 'article' : 'page',
    ...(page.author ? { author: page.author } : {}), ...(page.published ? { published: String(page.published).slice(0, 10) } : {}), ...(page.modified ? { modified: String(page.modified).slice(0, 10) } : {}),
    description: page.description, keywords: [page.primary_keyword, page.secondary_keywords].flat().filter(Boolean).join('; '),
    // Every distinct word of the body, so search finds topics a post covers beyond its title and summary.
    terms: [...new Set(String(page.body || '').toLowerCase().replace(/\]\([^)]*\)/g, ' ').split(/[^a-z0-9]+/).filter(w => w.length > 2))].join(' ')
  }));
  const toolList = await readJson('data/tools.json');
  const calculators = toolList.map(tool => ({ id: tool.url.split('/').filter(Boolean).pop(), name: tool.name, url: canonical(tool.url), category: tool.category, description: tool.description }));
  const mcpDir = path.join(dist, 'mcp');
  await mkdir(mcpDir, { recursive: true });
  await cp('src/mcp/server.php', path.join(mcpDir, 'index.php'));
  await cp('src/mcp/calculators.php', path.join(mcpDir, 'calculators.php'));
  await cp('src/mcp/calc', path.join(mcpDir, 'calc'), { recursive: true });
  await writeFile(path.join(mcpDir, 'data.json'), JSON.stringify({ site: { name: site.name, url: siteUrl, disclaimer: footerCopy.disclaimer }, server: mcpConfig, articles, calculators }) + '\n');
  const card = { $schema: 'https://static.modelcontextprotocol.io/schemas/v1/server-card.schema.json', name: mcpConfig.name, title: mcpConfig.title, version: mcpConfig.version, description: mcpConfig.description, websiteUrl: `${siteUrl}/`,
    ...(logoImage ? { icons: [{ src: `${siteUrl}${logoImage.path}`, mimeType: 'image/png' }] } : {}),
    remotes: [{ type: 'streamable-http', url: `${siteUrl}/mcp/`, supportedProtocolVersions: ['2025-11-25', '2025-06-18', '2025-03-26'] }] };
  const cardJson = JSON.stringify(card, null, 2) + '\n';
  await mkdir(path.join(dist, '.well-known', 'mcp'), { recursive: true });
  await writeFile(path.join(mcpDir, 'server-card.json'), cardJson);
  await writeFile(path.join(dist, '.well-known', 'mcp', 'server-card.json'), cardJson);
  await writeFile(path.join(dist, '.well-known', 'ai-catalog.json'), JSON.stringify({ entries: [{ type: 'application/mcp-server-card+json', url: `${siteUrl}/mcp/server-card` }] }, null, 2) + '\n');
}
const robotsText = await readFile(indexable ? 'src/static/robots-production.txt' : 'src/static/robots-staging.txt', 'utf8');
await writeFile(path.join(dist, 'robots.txt'), robotsText.replaceAll('{{SITE_URL}}', siteUrl));
const htaccess = await readFile('src/static/.htaccess', 'utf8');
await writeFile(path.join(dist, '.htaccess'), htaccess.replace('{{REDIRECTS}}', validateRedirects(redirects, pages.map(page => page.slug))));
await writeFile(path.join(dist, 'build-manifest.json'), JSON.stringify({ brand: site.name, environment: buildEnv, indexable, siteUrl, trackerSha256: site.tracker_sha256, pages: pages.map(page => ({ slug: page.slug, source: page.source, modified: page.modified || null })) }, null, 2) + '\n');
console.log(`Built ${pages.length} pages for ${site.name} (${buildEnv}; indexable=${indexable})`);
