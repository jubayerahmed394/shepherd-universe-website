/**
 * Shepherd Universe — browser test suite (Phase 2).
 *
 * Requires the local site running (tools/setup-local.sh serve) and the local
 * seed applied. Run: node tests/e2e/run.mjs   (BASE_URL overrides the target)
 *
 * Prints PASS/FAIL per check and exits non-zero on any failure.
 */
import { createRequire } from 'node:module';
import { execFileSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const require = createRequire(import.meta.url);
const { chromium } = require('playwright');
const axeSource = require('fs').readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');

const BASE = process.env.BASE_URL || 'http://localhost:8080';
const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const wp = (...args) => execFileSync(path.join(ROOT, 'tools/wp'), args, { encoding: 'utf8' }).trim();

const VIEWPORTS = { phone: [390, 844], tablet: [768, 1024], desktop: [1440, 900] };
let failures = 0;
let passes = 0;
const check = (name, ok, detail = '') => {
	ok ? passes++ : failures++;
	console.log(`${ok ? 'PASS' : 'FAIL'}  ${name}${!ok && detail ? `\n      ${detail}` : ''}`);
};

const articleUrl = wp('post', 'list', '--post_type=post', '--field=url', '--posts_per_page=1').replace(BASE, '');
const PAGES = ['/', '/magazine/', '/magazine/news/', articleUrl, '/about/', '/breeds/german-shepherd/', '/?s=sample'];

const browser = await chromium.launch();

// ---------- 1. Status codes ----------
{
	const ctx = await browser.newContext();
	const p = await ctx.newPage();
	for (const url of PAGES) {
		const r = await p.goto(BASE + url);
		check(`HTTP 200 ${url}`, r.status() === 200, `got ${r.status()}`);
	}
	const r404 = await p.goto(BASE + '/this-page-does-not-exist/');
	check('HTTP 404 for unknown URL', r404.status() === 404, `got ${r404.status()}`);
	const feed = await p.goto(BASE + '/magazine/news/feed/');
	check('Category feed resolves (/magazine/news/feed/)', feed.status() === 200, `got ${feed.status()}`);
	await ctx.close();
}

// ---------- 2. Per-viewport layout checks ----------
for (const [label, [w, h]] of Object.entries(VIEWPORTS)) {
	const ctx = await browser.newContext({ viewport: { width: w, height: h } });
	const p = await ctx.newPage();
	const errors = [];
	p.on('pageerror', (e) => errors.push(e.message));
	p.on('console', (m) => m.type() === 'error' && errors.push(m.text()));

	for (const url of PAGES) {
		errors.length = 0;
		await p.goto(BASE + url, { waitUntil: 'networkidle' });
		const info = await p.evaluate(() => ({
			overflow: document.documentElement.scrollWidth - window.innerWidth,
			h1: document.querySelectorAll('h1').length,
			noAlt: [...document.querySelectorAll('img')].filter((i) => !i.hasAttribute('alt')).map((i) => i.src),
		}));
		check(`[${label}] no horizontal overflow ${url}`, info.overflow <= 0, `overflow ${info.overflow}px`);
		check(`[${label}] exactly one <h1> ${url}`, info.h1 === 1, `found ${info.h1}`);
		check(`[${label}] all images have alt ${url}`, info.noAlt.length === 0, info.noAlt.join(', '));
		check(`[${label}] no console errors ${url}`, errors.length === 0, errors.join(' | '));
	}
	await ctx.close();
}

// ---------- 3. Keyboard: skip link ----------
{
	const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
	const p = await ctx.newPage();
	await p.goto(BASE + '/');
	await p.keyboard.press('Tab');
	const first = await p.evaluate(() => ({ cls: document.activeElement.className, href: document.activeElement.getAttribute('href') }));
	check('First Tab focuses the skip link', /skip-link/.test(first.cls), JSON.stringify(first));
	await p.keyboard.press('Enter');
	// Browsers move the sequential-focus starting point to the target; the next Tab must land inside <main>, past the header.
	await p.keyboard.press('Tab');
	const where = await p.evaluate(() => ({ inMain: !!document.activeElement.closest('main'), inHeader: !!document.activeElement.closest('header'), text: document.activeElement.textContent.trim().slice(0, 40) }));
	check('Skip link: next Tab lands inside <main> (header skipped)', where.inMain && !where.inHeader, JSON.stringify(where));
	await ctx.close();
}

// ---------- 4. Navigation: desktop inline, phone/tablet drawer ----------
for (const [label, [w, h]] of Object.entries(VIEWPORTS)) {
	const ctx = await browser.newContext({ viewport: { width: w, height: h } });
	const p = await ctx.newPage();
	await p.goto(BASE + '/', { waitUntil: 'networkidle' });
	const openBtn = p.locator('header nav.su-primary-nav .wp-block-navigation__responsive-container-open');
	const magLink = p.locator('header nav.su-primary-nav a', { hasText: 'Dog Magazine' });

	if (label === 'desktop') {
		check('[desktop] menu links visible inline', await magLink.isVisible());
		check('[desktop] hamburger hidden', !(await openBtn.isVisible()));
		continue;
	}
	check(`[${label}] hamburger visible`, await openBtn.isVisible());
	check(`[${label}] menu links hidden until opened`, !(await magLink.isVisible()));
	await openBtn.focus();
	await p.keyboard.press('Enter');
	await p.waitForTimeout(400);
	check(`[${label}] Enter opens drawer and shows links`, await magLink.isVisible());
	const expanded = await openBtn.getAttribute('aria-expanded');
	const dialog = await p.locator('header .wp-block-navigation__responsive-container.is-menu-open [role="dialog"], header .wp-block-navigation__responsive-container.is-menu-open').first().isVisible();
	check(`[${label}] drawer is open (dialog visible)`, dialog, `aria-expanded=${expanded}`);
	await p.keyboard.press('Escape');
	await p.waitForTimeout(400);
	check(`[${label}] Escape closes drawer`, !(await magLink.isVisible()));
	const back = await p.evaluate(() => document.activeElement?.className || '');
	check(`[${label}] focus returns to menu button`, /responsive-container-open/.test(back), back);
	await ctx.close();
}

// ---------- 5. Accessibility scan (axe-core, WCAG 2.x A/AA) ----------
for (const [label, [w, h]] of [['desktop', VIEWPORTS.desktop], ['phone', VIEWPORTS.phone]]) {
	const ctx = await browser.newContext({ viewport: { width: w, height: h } });
	const p = await ctx.newPage();
	for (const url of PAGES) {
		await p.goto(BASE + url, { waitUntil: 'networkidle' });
		await p.addScriptTag({ content: axeSource });
		const res = await p.evaluate(async () =>
			window.axe.run(document, { runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'] } })
		);
		const serious = res.violations.filter((v) => ['serious', 'critical'].includes(v.impact));
		check(
			`[${label}] axe: no serious/critical WCAG violations ${url}`,
			serious.length === 0,
			serious.map((v) => `${v.id} (${v.nodes.length}): ${v.nodes.slice(0, 2).map((n) => n.target.join(' ')).join('; ')}`).join(' || ')
		);
		const minor = res.violations.filter((v) => !['serious', 'critical'].includes(v.impact));
		if (minor.length) console.log(`      note: minor/moderate on ${url}: ${minor.map((v) => v.id).join(', ')}`);
	}
	await ctx.close();
}

// ---------- 6. Honest homepage: unbuilt sections hidden outside design preview ----------
{
	const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
	const p = await ctx.newPage();
	const sectionsPresent = async () =>
		p.evaluate(() => ['su-store-cats', 'su-products', 'su-community', 'su-dogs', 'su-academy', 'su-directory', 'su-newsletter', 'su-partners', 'su-mag-featured', 'su-trending'].filter((c) => document.querySelector('.' + c)));

	wp('option', 'update', 'su_design_preview', '0');
	try {
		await p.goto(BASE + '/', { waitUntil: 'networkidle' });
		const live = await sectionsPresent();
		const shouldHide = ['su-store-cats', 'su-products', 'su-community', 'su-dogs', 'su-academy', 'su-directory', 'su-newsletter'];
		check('Preview OFF: sections for unbuilt modules are hidden', shouldHide.every((c) => !live.includes(c)), `present: ${live.join(', ')}`);
		check('Preview OFF: magazine + partnerships sections still shown', ['su-mag-featured', 'su-trending', 'su-partners'].every((c) => live.includes(c)), `present: ${live.join(', ')}`);
		const sampleBadges = await p.locator('.su-badge').count();
		check('Preview OFF: no "Sample" placeholder cards rendered', sampleBadges === 0, `${sampleBadges} sample badges`);
	} finally {
		wp('option', 'update', 'su_design_preview', '1');
	}
	await p.goto(BASE + '/', { waitUntil: 'networkidle' });
	const preview = await sectionsPresent();
	check('Preview ON (local): all 10 content sections render', preview.length === 10, `present: ${preview.join(', ')}`);
	await ctx.close();
}

await browser.close();
console.log(`\n${passes} passed, ${failures} failed`);
process.exit(failures ? 1 : 0);
