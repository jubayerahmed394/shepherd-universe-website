/**
 * Shepherd Universe — browser test suite (Phase 2, extended for 0.5.0 platform modules).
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
const PAGES = ['/', '/magazine/', '/magazine/news/', articleUrl, '/shop/', '/shop/category/apparel/', '/shop/product/rope-tug-toy/', '/community/', '/community/dogs/', '/community/dogs/nova/', '/academy/', '/directory/', '/partners/', '/about/', '/community/join/', '/breeds/german-shepherd/', '/?s=dog', '/shop/problem/walks-pulling/', '/saved-articles/',
	'/films/', '/films/category/gsd-stories/', '/films/born-to-work-a-day-with-search-and-rescue-shepherds/', '/breeds/', '/breeds/goldendoodle/',
	'/academy/courses/', '/academy/courses/responsible-ownership-essentials/', '/academy/topic/puppy-foundations/',
	'/directory/listing/example-dog-walkers/', '/directory/service/veterinarians/', '/shop/category/training-equipment/'];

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
	const latest = await p.goto(BASE + '/magazine/latest/');
	check('Latest Stories (/magazine/latest/) resolves', latest.status() === 200, `got ${latest.status()}`);
	for (const locked of ['/cart/', '/checkout/']) {
		await p.goto(BASE + locked);
		check(`Checkout lock: ${locked} redirects to the shop`, new URL(p.url()).pathname === '/shop/', p.url());
	}
	const priv = await p.goto(BASE + '/community/dogs/shadow/');
	check('Private dog profile returns 404 to visitors', priv.status() === 404, `got ${priv.status()}`);
	await p.goto(BASE + '/community/dogs/');
	check('Dog archive does not list the private profile', !(await p.locator('text=Shadow').count()));
	await p.goto(BASE + '/shop/product/everyday-padded-harness/');
	check('Demo product shows the demo notice instead of a buy link', (await p.locator('.su-buy__demo').count()) > 0);
	check('Demo product has no outbound retailer link', (await p.locator('a[href^="https://example.com"]').count()) === 0);
	check('No cart or account icon injected in the header', (await p.locator('header .wp-block-woocommerce-mini-cart, header .wp-block-woocommerce-customer-account').count()) === 0);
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
	const magLink = p.locator('header nav.su-primary-nav a', { hasText: /^Magazine$/ }).first();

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

// ---------- 6. Honest homepage: unbuilt sections hidden outside design preview (editorial homepage, theme 0.6.0) ----------
{
	const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
	const p = await ctx.newPage();
	// Cover, The Latest, The Long Read, Films, Breed Universe, Living With Dogs, Community, Newsletter.
	const ALL = ['su-cover', 'su-latest', 'su-longread', 'su-cinema', 'su-breeds', 'su-living', 'su-community', 'su-letter'];
	const present = async () => p.evaluate((all) => all.filter((c) => document.querySelector('.' + c)), ALL);

	wp('option', 'update', 'su_design_preview', '0');
	try {
		await p.goto(BASE + '/', { waitUntil: 'networkidle' });
		const live = await present();
		check('Preview OFF: the unbuilt community section is hidden', !live.includes('su-community'), `present: ${live.join(', ')}`);
		check('Preview OFF: built sections (cover, latest, long read, films, breeds, living) shown', ['su-cover', 'su-latest', 'su-longread', 'su-cinema', 'su-breeds', 'su-living'].every((c) => live.includes(c)), `present: ${live.join(', ')}`);
		// The newsletter band only appears once a Kit form ID is configured (SU_KIT_FORM_NEWSLETTER).
		const kitOn = wp('eval', 'echo ShepherdCore\\Newsletter::connected() ? 1 : 0;').trim() === '1';
		check(`Preview OFF: newsletter band ${kitOn ? 'shown (Kit connected)' : 'hidden (Kit not connected)'}`, live.includes('su-letter') === kitOn, `present: ${live.join(', ')}`);
		const badges = await p.locator('.su-badge, .su-ed-demo').count();
		check('Preview OFF: no example/sample badges on the homepage', badges === 0, `${badges} badges`);
		check('Preview OFF: no preview bar', (await p.locator('.su-preview-bar').count()) === 0);
	} finally {
		wp('option', 'update', 'su_design_preview', '1');
	}
	await p.goto(BASE + '/', { waitUntil: 'networkidle' });
	const preview = await present();
	check(`Preview ON (local): all ${ALL.length} homepage sections render`, preview.length === ALL.length, `present: ${preview.join(', ')}`);
	check('Preview ON: preview bar explains demo content', (await p.locator('.su-preview-bar').count()) === 1);
	const links = await p.locator('main a').evaluateAll((as) => as.map((a) => a.getAttribute('href')));
	check('Home: every link in main has a real destination', links.length > 20 && links.every((h) => h && h !== '#'), `${links.length} links`);
	const titles = await p.locator('.su-cover__title, .su-latest h3 a, .su-latest__list-title, .su-longread__title').allTextContents();
	check('Home: no story appears twice', new Set(titles.map((t) => t.trim())).size === titles.length, titles.join(' | '));
	await ctx.close();
}

// ---------- 6b. Newsletter connected to Kit (stand-in; no request leaves the machine) ----------
// A fixture mu-plugin fakes a connected Kit form and answers every *.kit.com request
// itself. It only acts on a 'local' site while the option su_e2e_kit is set, and is
// removed in `finally`. The real visitor state is tested: design preview OFF.
{
	const fs = require('fs');
	const SHIM = path.join(ROOT, 'wp-content/mu-plugins/zz-e2e-kit-stand-in.php');
	const KIT_URL = 'https://app.kit.com/forms/1234567/subscriptions';
	const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 } });
	const p = await ctx.newPage();
	const browserKitHits = [];
	p.on('request', (r) => { if (/(^|\.)kit\.com$|convertkit\.com$/.test(new URL(r.url()).hostname)) browserKitHits.push(r.url()); });
	const setReply = (reply) => wp('option', 'update', 'su_e2e_kit', JSON.stringify({ reply }), '--format=json');
	const kitLog = () => JSON.parse(wp('option', 'get', 'su_e2e_kit_log', '--format=json') || '[]');
	const resetLog = () => wp('option', 'update', 'su_e2e_kit_log', '[]', '--format=json');
	// The handler allows 5 sign-ups per hour per connection; the browser and WP-CLI both come from 127.0.0.1.
	const resetRate = () => wp('eval', '$_SERVER["REMOTE_ADDR"]="127.0.0.1"; delete_transient( ( new ReflectionMethod( "ShepherdCore\\Newsletter", "client_key" ) )->invoke( null ) );');
	const subs = () => wp('post', 'list', '--post_type=su_subscriber', '--post_status=any', '--format=count');
	const F = '#newsletter form.su-nl-form';
	// Load the home page and wait out the 3-second bot time trap before submitting.
	const openForm = async (wait = true) => {
		resetRate();
		await p.goto(BASE + '/', { waitUntil: 'networkidle' });
		if (wait) await p.waitForTimeout(3200);
	};
	const fillValid = async (email = 'E2E.Reader@Example.com') => {
		await p.fill(`${F} input[type=email]`, email);
		await p.check(`${F} input[name=su_consent]`);
	};
	const submit = async () => Promise.all([p.waitForURL(/[?&]newsletter=/), p.click(`${F} button[type=submit]`)]);
	const state = () => new URL(p.url()).searchParams.get('newsletter');
	const subs0 = subs();

	fs.copyFileSync(path.join(ROOT, 'tests/e2e/fixtures/kit-stand-in.php'), SHIM);
	wp('option', 'update', 'su_design_preview', '0');
	setReply('success'); resetLog();
	try {
		// C1. Visible only when connected.
		check('Kit connected (stand-in): plugin reports connected', wp('eval', 'echo ShepherdCore\\Newsletter::connected() ? 1 : 0;') === '1');
		await openForm(false);
		check('Kit connected: newsletter band shown with preview OFF', (await p.locator('.su-letter').count()) === 1 && (await p.locator(F).isVisible()));

		// C2. Form structure: posts to WordPress, never to Kit; trap fields in place.
		const html = await p.content();
		check('Kit connected: form posts to admin-post.php (POST)', /admin-post\.php$/.test(await p.getAttribute(F, 'action')) && (await p.getAttribute(F, 'method')) === 'post');
		check('Kit connected: nonce, signed timestamp and action fields present', (await p.locator(`${F} [name=su_newsletter_nonce]`).count()) === 1 && (await p.locator(`${F} [name=su_ts]`).count()) === 1 && (await p.locator(`${F} [name=su_sig]`).count()) === 1 && (await p.inputValue(`${F} [name=action]`)) === 'su_newsletter');
		const hp = await p.$eval(`${F} [name=website_url]`, (e) => { const r = e.getBoundingClientRect(); return { offscreen: r.right <= 0 || r.bottom <= 0 || r.width <= 1, ariaHidden: !!e.closest('[aria-hidden="true"]'), tab: e.tabIndex }; });
		check('Kit connected: honeypot off-screen, aria-hidden and not tabbable', hp.offscreen && hp.ariaHidden && hp.tab === -1, JSON.stringify(hp));
		check('Kit connected: email is type=email + required; consent box required', (await p.getAttribute(`${F} input[name=su_email]`, 'type')) === 'email' && (await p.locator(`${F} input[name=su_email][required]`).count()) === 1 && (await p.locator(`${F} input[name=su_consent][required]`).count()) === 1);
		check('Kit connected: form links to the privacy policy', (await p.locator(`${F} a[href*="privacy"]`).count()) >= 1);
		check('Kit connected: page exposes no Kit endpoint or API key', !html.includes('kit.com') && !/api[_-]?key/i.test(html));

		// C3. Accessibility of the connected form.
		await p.addScriptTag({ content: axeSource });
		const ax = await p.evaluate(async () => (await window.axe.run('#newsletter', { runOnly: ['wcag2a', 'wcag2aa'] })).violations.map((v) => v.id));
		check('Kit connected: newsletter section has no axe violations', ax.length === 0, ax.join(', '));

		// C4. Browser-side validation blocks bad input before anything is sent.
		resetLog();
		const u0 = p.url();
		await p.fill(`${F} input[type=email]`, 'not-an-email'); await p.check(`${F} input[name=su_consent]`);
		await p.click(`${F} button[type=submit]`); await p.waitForTimeout(400);
		check('Bad input: invalid email is blocked in the browser', p.url() === u0 && !(await p.$eval(`${F} input[type=email]`, (e) => e.checkValidity())));
		await p.fill(`${F} input[type=email]`, 'reader@example.com'); await p.uncheck(`${F} input[name=su_consent]`);
		await p.click(`${F} button[type=submit]`); await p.waitForTimeout(400);
		check('Bad input: missing consent is blocked in the browser', p.url() === u0);
		check('Bad input: nothing reached Kit', kitLog().length === 0);

		// C5. Valid sign-up: confirmation message, exact request to Kit, nothing stored.
		await openForm(); resetLog();
		await fillValid(); await submit();
		const log = kitLog();
		check('Valid sign-up: redirected back with newsletter=joined#newsletter', state() === 'joined' && new URL(p.url()).hash === '#newsletter', p.url());
		check('Valid sign-up: "check your inbox" status message shown', (await p.locator('#newsletter [role=status]').innerText()).includes('Check your inbox for a confirmation email'));
		check('Valid sign-up: spam-folder tip shown', (await p.locator('#newsletter .su-nl-form__note').innerText()).includes('spam'));
		check('Valid sign-up: exactly one request to the Kit stand-in', log.length === 1, JSON.stringify(log));
		check('Valid sign-up: POST to the Kit form endpoint', log[0]?.url === KIT_URL && log[0]?.method === 'POST', JSON.stringify(log[0]));
		check('Valid sign-up: payload is only email_address, lowercased', JSON.stringify(log[0]?.body) === JSON.stringify({ email_address: 'e2e.reader@example.com' }), JSON.stringify(log[0]?.body));
		check('Valid sign-up: address not stored in WordPress', subs() === subs0);
		const ax2 = await p.evaluate(async () => (await window.axe?.run('#newsletter', { runOnly: ['wcag2a', 'wcag2aa'] }))?.violations.map((v) => v.id) ?? []);
		check('Valid sign-up: success state has no axe violations', ax2.length === 0, ax2.join(', '));

		// C6. Spam traps: honeypot and too-fast submit look like success but send nothing.
		await openForm(); resetLog();
		await fillValid('bot@example.com');
		await p.evaluate((f) => { document.querySelector(f + ' [name=website_url]').value = 'https://spam.example'; }, F);
		await submit();
		check('Spam trap: honeypot submit looks successful to the bot', state() === 'joined');
		check('Spam trap: honeypot submit sends nothing to Kit', kitLog().length === 0);
		await openForm(false); resetLog();
		await fillValid('fast@example.com'); await submit();
		check('Spam trap: submit under 3 seconds looks successful but sends nothing', state() === 'joined' && kitLog().length === 0);

		// C7. Server-side validation when browser checks are bypassed.
		await openForm(); resetLog();
		await p.$eval(F, (f) => { f.noValidate = true; });
		await p.fill(`${F} input[type=email]`, 'not-an-email'); await p.check(`${F} input[name=su_consent]`);
		await submit();
		check('Bad input (server): invalid email -> error alert', state() === 'error' && (await p.locator('#newsletter [role=alert]').innerText()).includes('valid email'));
		await openForm(); await p.$eval(F, (f) => { f.noValidate = true; });
		await p.fill(`${F} input[type=email]`, 'reader@example.com');
		await submit();
		check('Bad input (server): missing consent -> error alert', state() === 'error');
		await openForm(); await fillValid();
		await p.$eval(F, (f) => { f.querySelector('[name=su_newsletter_nonce]').value = 'forged'; });
		await submit();
		check('Bad input (server): forged nonce -> error', state() === 'error');
		check('Bad input (server): nothing reached Kit', kitLog().length === 0);

		// C8. Kit failures: honest retry message, the form stays usable, never a false success.
		for (const reply of ['failed', '500', 'network']) {
			setReply(reply); await openForm(); resetLog();
			await fillValid(); await submit();
			const alert = p.locator('#newsletter [role=alert]');
			check(`Kit failure (${reply}): retry message, no success`, state() === 'retry' && (await alert.innerText()).includes('couldn’t sign you up') && (await p.locator('#newsletter [role=status]').count()) === 0);
			check(`Kit failure (${reply}): the request was attempted once and the form is shown again`, kitLog().length === 1 && (await p.locator(F).isVisible()));
		}
		setReply('success');

		// C9. Rate limit: the 6th sign-up within an hour from one connection is refused.
		await openForm(); resetLog();
		const fields = await p.$$eval(`${F} input[type=hidden]`, (els) => Object.fromEntries(els.map((e) => [e.name, e.value])));
		const results = [];
		for (let i = 1; i <= 6; i++) {
			const r = await p.request.post(BASE + '/wp-admin/admin-post.php', { form: { ...fields, website_url: '', su_email: `rate${i}@example.com`, su_consent: '1' }, headers: { Referer: BASE + '/' }, maxRedirects: 0 });
			results.push(new URL(r.headers().location || '/', BASE).searchParams.get('newsletter'));
		}
		check('Rate limit: 5 sign-ups accepted, the 6th refused', results.slice(0, 5).every((r) => r === 'joined') && results[5] === 'error', results.join(','));
		check('Rate limit: only the 5 accepted sign-ups reached Kit', kitLog().length === 5, String(kitLog().length));

		// C10. No browser request ever went to Kit; the stand-in got everything.
		check('No browser request to kit.com during the connected run', browserKitHits.length === 0, browserKitHits.join(', '));
	} finally {
		try { fs.unlinkSync(SHIM); } catch { /* already gone */ }
		for (const o of ['su_e2e_kit', 'su_e2e_kit_log']) { try { execFileSync(path.join(ROOT, 'tools/wp'), ['option', 'delete', o], { stdio: 'ignore' }); } catch { /* not set */ } }
		resetRate();
		wp('option', 'update', 'su_design_preview', '1');
	}
	// C11. Teardown restores the hidden state.
	wp('option', 'update', 'su_design_preview', '0');
	try {
		await p.goto(BASE + '/', { waitUntil: 'networkidle' });
		check('After teardown: newsletter band hidden again (Kit not connected)', (await p.locator('.su-letter').count()) === 0 && wp('eval', 'echo ShepherdCore\\Newsletter::connected() ? 1 : 0;') === '0');
		check('After teardown: stand-in removed', !fs.existsSync(SHIM));
	} finally {
		wp('option', 'update', 'su_design_preview', '1');
	}
	await ctx.close();
}

// ---------- 7. Directory search (server-side filters) ----------
{
	const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
	const p = await ctx.newPage();
	await p.goto(BASE + '/directory/?service=groomers', { waitUntil: 'networkidle' });
	const groomers = await p.locator('.su-listing-card').count();
	check('Directory: ?service=groomers shows only the groomer listing', groomers === 1, `${groomers} cards`);
	await p.selectOption('.su-dir-search select[name=service]', '');
	await p.selectOption('.su-dir-search select[name=country]', 'UK');
	await Promise.all([p.waitForNavigation(), p.click('.su-dir-search button[type=submit]')]);
	const uk = await p.locator('.su-listing-card').count();
	check('Directory: country filter (UK) works from the search form', uk === 2, `${uk} cards`);
	check('Directory: sample listings are labelled as not real businesses', (await p.locator('.su-listing-card .su-badge', { hasText: 'not a real business' }).count()) === uk);
	check('Directory: no sample listing carries a Verified badge', (await p.locator('.su-badge--verified').count()) === 0);
	await p.goto(BASE + '/directory/listing/example-dog-walkers/', { waitUntil: 'networkidle' });
	check('Listing page: demo listing shows no outbound website link', (await p.locator('.su-listing-details a[rel~="nofollow"], .su-listing-details a[href^="http"]:not([href*="localhost"])').count()) === 0);
	await ctx.close();
}


// ---------- 8. Magazine & gear features (Editors' Picks, filter bar, problem-first gear, SEO) ----------
{
	const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
	const p = await ctx.newPage();
	await p.goto(BASE + '/', { waitUntil: 'networkidle' });
	check('Home: the cover story is the single <h1>', (await p.locator('h1').count()) === 1 && (await p.locator('.su-cover h1').count()) === 1);
	await p.goto(BASE + '/magazine/', { waitUntil: 'networkidle' });
	const picks = await p.locator('.su-trend__item').allTextContents();
	check('Magazine: Trending panel lists 3-5 stories', picks.length >= 3 && picks.length <= 5, `${picks.length}`);
	check('Magazine: Trending panel excludes the featured (sticky) story', !picks.some((t) => /German Shepherd, Explained/.test(t)), picks.join(' | '));
	check('Magazine: Trending is honestly labelled while view data is thin', /Editors.? picks/.test(await p.locator('.su-trend__label').textContent()));
	check('Magazine: filter bar present with "All stories" current', (await p.locator('.su-filterbar .su-fchip[aria-current="page"]').textContent()) === 'All stories');
	await p.goto(BASE + '/magazine/news/', { waitUntil: 'networkidle' });
	check('Category page: filter bar highlights the current category', (await p.locator('.su-fchip[aria-current="page"]').textContent()) === 'Dog News');
	await p.fill('#su-fsearch-q', 'crate');
	await Promise.all([p.waitForNavigation(), p.click('.su-fsearch button')]);
	check('Filter bar search goes to WordPress search', new URL(p.url()).searchParams.get('s') === 'crate', p.url());
	await p.goto(BASE + '/shop/', { waitUntil: 'networkidle' });
	check('Shop: product cards lead with the problem solved', (await p.locator('.su-card--product .su-solves').count()) >= 8);
	check('Shop: product cards show a "Good to know" caveat', (await p.locator('.su-card--product .su-good').count()) >= 8);
	await p.goto(BASE + '/shop/problem/shedding/', { waitUntil: 'networkidle' });
	const shed = await p.locator('.su-card--product').count();
	check('Problem page lists only matching gear (Shedding = 1)', shed === 1, `${shed}`);
	const art = await p.request.get(BASE + articleUrl);
	const html = await art.text();
	check('Article: meta description present (Rank Math)', /<meta name="description" content="[^"]{40,}/.test(html));
	check('Article: Article + BreadcrumbList structured data', /"@type":"Article"/.test(html) && /"BreadcrumbList"/.test(html));
	const sm = await (await p.request.get(BASE + '/sitemap_index.xml')).status();
	check('XML sitemap index resolves', sm === 200, `${sm}`);
	const dogs = await (await p.request.get(BASE + '/su_dog-sitemap.xml')).text();
	check('Dog sitemap excludes the private profile', /community\/dogs\/nova/.test(dogs) && !/community\/dogs\/shadow/.test(dogs));
	await ctx.close();
}

// ---------- 9. Saved articles (logged-in flow) ----------
{
	const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
	const p = await ctx.newPage();
	await p.goto(BASE + articleUrl, { waitUntil: 'networkidle' });
	check('Logged out: article offers "Log in to save"', (await p.locator('a.su-save', { hasText: 'Log in to save' }).count()) === 1);
	const anon = await p.request.post(BASE + '/wp-json/shepherd/v1/saved/1');
	check('Saved API rejects logged-out requests', [401, 403].includes(anon.status()), `${anon.status()}`);
	const pass = require('fs').readFileSync(path.join(ROOT, '.local-credentials'), 'utf8').match(/password: (\S+)/)[1];
	await p.goto(BASE + '/wp-login.php');
	await p.fill('#user_login', 'su_admin');
	await p.fill('#user_pass', pass);
	await Promise.all([p.waitForNavigation(), p.click('#wp-submit')]);
	await p.goto(BASE + articleUrl, { waitUntil: 'networkidle' });
	const btn = p.locator('button.su-save');
	await btn.waitFor();
	const before = await btn.getAttribute('aria-pressed');
	if (before === 'true') { await btn.click(); await p.waitForTimeout(600); }
	await btn.click();
	await p.waitForFunction(() => document.querySelector('button.su-save')?.getAttribute('aria-pressed') === 'true', null, { timeout: 5000 }).catch(() => {});
	check('Logged in: "Save article" saves (aria-pressed=true, label "Saved")', (await btn.getAttribute('aria-pressed')) === 'true' && (await btn.textContent()).trim() === 'Saved');
	await p.goto(BASE + '/saved-articles/', { waitUntil: 'networkidle' });
	check('Saved articles page lists the saved story', (await p.locator('.su-saved-grid .su-card__title').allTextContents()).some((t) => /German Shepherd, Explained/.test(t)));
	await p.goto(BASE + articleUrl, { waitUntil: 'networkidle' });
	await p.locator('button.su-save').click();
	await p.waitForFunction(() => document.querySelector('button.su-save')?.getAttribute('aria-pressed') === 'false', null, { timeout: 5000 }).catch(() => {});
	check('Clicking again unsaves', (await p.locator('button.su-save').getAttribute('aria-pressed')) === 'false');
	await ctx.close();
}

// ---------- 10. Platform modules (0.5.0): films, breeds, shop, academy, partnerships, trending ----------
{
	const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
	const p = await ctx.newPage();
	// Films: no fake players.
	await p.goto(BASE + '/films/born-to-work-a-day-with-search-and-rescue-shepherds/', { waitUntil: 'networkidle' });
	check('Film without a video shows "In production", not a player', (await p.locator('.su-player--pending').count()) === 1 && (await p.locator('.su-player iframe, .su-player__play').count()) === 0);
	check('Film page shows related films', (await p.locator('.su-film-related .su-film-card').count()) >= 1);
	await p.goto(BASE + '/', { waitUntil: 'networkidle' });
	const feat = (await p.locator('.su-cinema .su-film-feature__title').textContent()).trim();
	const grid = await p.locator('.su-cinema .su-film-card__title').allTextContents();
	check('Home films: featured film is not repeated in the grid', grid.length === 3 && !grid.some((t) => t.trim() === feat), `${feat} | ${grid.join(' | ')}`);
	await p.goto(BASE + '/films/category/documentaries/', { waitUntil: 'networkidle' });
	check('Empty film category shows an honest empty state', (await p.locator('.su-empty').count()) === 1);
	// Breeds: ten profiles, each with all sections and sources.
	const breeds = ['german-shepherd', 'golden-retriever', 'labrador-retriever', 'french-bulldog', 'goldendoodle', 'border-collie', 'rottweiler', 'siberian-husky', 'beagle', 'dachshund'];
	for (const b of breeds) {
		const html = await (await p.request.get(`${BASE}/breeds/${b}/`)).text();
		const sections = (html.match(/class="su-breed-profile__section"/g) || []).length;
		check(`Breed profile /breeds/${b}/ has 9 sections incl. sources and a vet disclaimer`, sections === 9 && /su-breed-profile__vet/.test(html) && /id="breed-sources"/.test(html), `${sections} sections`);
	}
	await p.goto(BASE + '/breeds/', { waitUntil: 'networkidle' });
	check('Breed hub lists the 10 breeds', (await p.locator('.su-breed-card').count()) === 10);
	// Shop: compare table, pros/cons, affiliate redirect, prices.
	await p.goto(BASE + '/shop/category/training-equipment/', { waitUntil: 'networkidle' });
	check('Training Equipment category has a comparison table', (await p.locator('.su-compare__table tbody tr').count()) >= 2);
	await p.goto(BASE + '/shop/product/training-treat-pouch/', { waitUntil: 'networkidle' });
	check('Product page shows pros, cons and dog-size fit', (await p.locator('.su-proscons__col').count()) === 3);
	check('No invented prices on demo products', (await p.locator('.su-buy .woocommerce-Price-amount, .summary .woocommerce-Price-amount').count()) === 0);
	const pid = wp('post', 'list', '--post_type=product', '--name=training-treat-pouch', '--field=ID');
	const go = await p.request.get(`${BASE}/go/${pid}/`, { maxRedirects: 0 });
	check('/go/ID for a demo product redirects to the shop, not a retailer', go.status() === 302 && /\/shop\/$/.test(go.headers().location || ''), `${go.status()} ${go.headers().location}`);
	check('/go/ responses are noindex', /noindex/.test(go.headers()['x-robots-tag'] || ''), go.headers()['x-robots-tag']);
	// Academy: honest status.
	await p.goto(BASE + '/academy/courses/responsible-ownership-essentials/', { waitUntil: 'networkidle' });
	check('Course page states it is in development and cannot be bought', /not open for enrolment/i.test(await p.locator('.su-course-details').textContent()));
	check('Course page has no add-to-cart or enrol button', (await p.locator('button:has-text("Enrol"), a:has-text("Enrol now"), .add_to_cart_button').count()) === 0);
	// Partnership form: valid, honeypot, tampered nonce.
	const before = Number(wp('post', 'list', '--post_type=su_enquiry', '--post_status=any', '--format=count'));
	const fill = async () => {
		await p.goto(BASE + '/partners/', { waitUntil: 'networkidle' });
		await p.waitForTimeout(4500);
		await p.fill('#su-pe-name', 'E2E Test'); await p.fill('#su-pe-company', 'E2E Example Co'); await p.fill('#su-pe-email', 'e2e@example.com');
		await p.fill('#su-pe-msg', 'Automated test enquiry from the local test suite. Please ignore.'); await p.check('input[name=su_consent]');
	};
	const submit = () => Promise.all([p.waitForNavigation(), p.click('.su-partner-form button[type=submit]')]);
	await fill(); await submit();
	check('Partner form: valid enquiry shows the thank-you message', (await p.locator('.su-form-done').count()) === 1);
	await fill(); await p.evaluate(() => { document.querySelector('input[name=website_url]').value = 'http://spam.example'; }); await submit();
	await fill(); await p.evaluate(() => { document.querySelector('input[name=su_partner_nonce]').value = 'x'; }); await submit();
	check('Partner form: tampered nonce shows an error', (await p.locator('.su-form-error').count()) === 1);
	const ids = wp('post', 'list', '--post_type=su_enquiry', '--post_status=any', '--field=ID').split(/\s+/).filter(Boolean);
	check('Partner form: exactly one enquiry stored (honeypot and bad nonce dropped)', ids.length === before + 1, `${before} -> ${ids.length}`);
	check('Enquiries are private (not publicly queryable)', (await p.request.get(`${BASE}/?post_type=su_enquiry&p=${ids[0]}`)).status() !== 200 || !(await (await p.request.get(`${BASE}/?post_type=su_enquiry&p=${ids[0]}`)).text()).includes('E2E Example Co'));
	for (const id of ids.slice(0, ids.length - before)) wp('post', 'delete', id, '--force');
	// Trending beacon.
	const aid = wp('post', 'list', '--post_type=post', '--posts_per_page=1', '--field=ID');
	const clearViews = () => { try { wp('post', 'meta', 'delete', aid, '_su_views'); } catch { /* no views recorded */ } };
	const ua = `Mozilla/5.0 E2E-${Date.now()}`; // unique per run: the 30-minute dedupe key includes the user agent
	clearViews();
	const v1 = await (await p.request.post(`${BASE}/wp-json/shepherd/v1/view/${aid}`, { headers: { 'User-Agent': ua } })).json();
	const v2 = await (await p.request.post(`${BASE}/wp-json/shepherd/v1/view/${aid}`, { headers: { 'User-Agent': ua } })).json();
	const vb = await (await p.request.post(`${BASE}/wp-json/shepherd/v1/view/${aid}`, { headers: { 'User-Agent': 'Googlebot/2.1' } })).json();
	check('View beacon counts once per visitor window and ignores bots', v1.counted === true && v2.counted === false && vb.counted === false, JSON.stringify([v1, v2, vb]));
	clearViews();
	await ctx.close();
}

await browser.close();
console.log(`\n${passes} passed, ${failures} failed`);
process.exit(failures ? 1 : 0);
