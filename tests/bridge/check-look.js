// Checks how the banquet page looks in a real browser, with scrollbars that take
// up space, on a computer-sized and a phone-sized screen. bin/check-theme runs
// this in a Playwright container; it isn't meant to be run by itself.
//
//   node check-look.js look <page URL> <theme.json>
//     Checks the page's body. Prints an "ok" or "FAIL" line for each check.
//   node check-look.js describe <page URL> <selector>
//     Prints the box and the styles of what the selector finds and of every
//     element inside it, one to a line, with links as they are when pointed at
//     and focused too. bin/check-theme compares two of these. The selector "body"
//     stands for what is inside the page's body, under the bridge or the mhba
//     theme, and prints only the styles that show.
//   node check-look.js editor <site URL> <page ID> <theme.json>
//     Checks the text sizes in the page's block editor, as an administrator.
//
// Exits non-zero only when it could not finish.
const fs = require('fs');
const { chromium } = require('playwright');

// The sizes at the ends of the fluid type scale: at a phone's width every token
// is at its smallest, at a computer's at its largest. 320px and wideSize are
// where WordPress starts and stops scaling.
const screens = [
	{ name: 'a computer', width: 1440, height: 900, end: 'max' },
	{ name: 'a phone', width: 320, height: 640, end: 'min' },
];

const note = (problems, what) =>
	console.log(problems.length ? `FAIL ${what}: ${problems.slice(0, 5).join('; ')}` : `ok ${what}`);

// The pixels each text size token gives at 16px to the rem.
function tokenSizes(themeJson, end) {
	const { fontSizes } = JSON.parse(fs.readFileSync(themeJson, 'utf8')).settings.typography;
	return Object.fromEntries(fontSizes.map((t) => [t.slug, parseFloat(t.fluid ? t.fluid[end] : t.size) * 16]));
}

const wideSize = (themeJson) => parseFloat(JSON.parse(fs.readFileSync(themeJson, 'utf8')).settings.layout.wideSize);

// The size each heading, paragraph and list item should be, against what it is.
// Run in the page.
function wrongSizes([root, sizes]) {
	const byTag = { H1: 'xx-large', H2: 'x-large', H3: 'large', P: 'medium', LI: 'medium' };
	const found = [...document.querySelectorAll(Object.keys(byTag).map((t) => `${root} ${t}`).join())];
	const wrong = found.flatMap((el) => {
		const slug = Object.keys(sizes).find((s) => el.classList.contains(`has-${s}-font-size`)) || byTag[el.tagName];
		const is = parseFloat(getComputedStyle(el).fontSize);
		return Math.abs(is - sizes[slug]) < 0.1 ? [] : [`${el.tagName.toLowerCase()} "${el.textContent.trim().slice(0, 30)}" is ${is}px, not ${sizes[slug]}px`];
	});
	const missing = Object.keys(byTag).filter((t) => !found.some((el) => el.tagName === t));
	return missing.length ? [`found no ${missing.join(', ').toLowerCase()}`] : wrong;
}

// Each list directly in a section, against the heading above it. Run in the page.
function listsOutOfLine(root) {
	const lists = [...document.querySelectorAll(`${root} .wp-block-group.alignfull .wp-block-list`)].filter((l) => !l.closest('.wp-block-columns'));
	return !lists.length ? ['found no list directly in a section'] : lists.flatMap((list) => {
		let above = list.previousElementSibling;
		while (above && !/^H\d$/.test(above.tagName)) above = above.previousElementSibling;
		if (!above) return ['a list has no heading above it'];
		const [x, headingX] = [list, above].map((el) => el.getBoundingClientRect().left);
		return Math.abs(x - headingX) < 1 ? [] : [`the list under "${above.textContent}" starts at ${x}px, its heading at ${headingX}px`];
	});
}

// Whether the page scrolls sideways, and each full-width section against the
// window, less its scrollbar. Run in the page.
function notFullWidth(root) {
	const { clientWidth, scrollWidth } = document.documentElement;
	if (window.innerWidth === clientWidth) return ['the browser shows no scrollbar, so this check proves nothing'];
	const sections = [...document.querySelectorAll(`${root} .wp-block-group.alignfull`)];
	const problems = sections.length ? [] : ['found no sections'];
	if (scrollWidth > clientWidth) problems.push(`the page is ${scrollWidth}px wide in a ${clientWidth}px window`);
	for (const section of sections) {
		const { left, right } = section.getBoundingClientRect();
		if (Math.abs(left) > 1 || Math.abs(right - clientWidth) > 1) problems.push(`a section runs from ${left} to ${right}px, not 0 to ${clientWidth}px`);
	}
	return problems;
}

// The hero's columns against the wide width, and its photo against its column.
// Run in the page.
async function heroTooWide([root, wide]) {
	const columns = document.querySelector(`${root} .wp-block-group.alignfull .wp-block-columns.alignwide`);
	const photo = columns?.querySelector('.wp-block-column .wp-block-image img');
	if (!photo) return ['found no columns with a photo'];
	await photo.decode(); // fails when the photo does not load
	const problems = [];
	const width = columns.getBoundingClientRect().width;
	const most = Math.min(wide, document.documentElement.clientWidth);
	if (Math.abs(width - most) > 1) problems.push(`the columns are ${width}px wide, not ${most}px`);
	const column = photo.closest('.wp-block-column').getBoundingClientRect();
	for (const el of [photo, photo.closest('figure')]) {
		const box = el.getBoundingClientRect();
		// The photo fills its column, so falling short of it is wrong too.
		if (['left', 'right', 'top', 'bottom'].some((side) => Math.abs(box[side] - column[side]) > 1)) {
			problems.push(`the ${el.tagName.toLowerCase()} is at ${box.left} to ${box.right}px, its column at ${column.left} to ${column.right}px`);
		}
	}
	return problems;
}

// Each list item's lines, once it is long enough to wrap: all start at the same
// place, right of where the list itself starts. Changes the page, so it comes
// last. Run in the page.
function itemsNotIndented(root) {
	const items = [...document.querySelectorAll(`${root} .wp-block-list > li`)];
	return !items.length ? ['found no list items'] : items.flatMap((item) => {
		const name = item.textContent.trim();
		item.append(' and more words to make it wrap'.repeat(10));
		const text = document.createRange();
		text.selectNodeContents(item);
		const starts = new Map(); // each line's top, and its leftmost text
		for (const { top, left } of text.getClientRects()) starts.set(top, Math.min(left, starts.get(top) ?? Infinity));
		const [first, ...rest] = starts.values();
		if (!rest.length) return [`"${name}" did not wrap`];
		const list = item.parentElement.getBoundingClientRect().left;
		if (rest.some((left) => Math.abs(left - first) > 1)) return [`"${name}" starts at ${first}px and wraps to ${rest[0]}px`];
		return first - list < 10 ? [`"${name}" is at its list's left edge, with no room for the bullet`] : [];
	});
}

// The bridge's wrapper around the page's body, or the block theme's.
const body = async (page) => ((await page.$('.mhba-new-look')) ? '.mhba-new-look' : 'main .entry-content');

async function open(browser, url, { width, height }) {
	const page = await browser.newPage({ viewport: { width, height } });
	const response = await page.goto(url);
	if (!response.ok()) throw new Error(`${url} answered ${response.status()}`);
	await page.evaluate(() => document.fonts.ready);
	return page;
}

async function look(browser, url, themeJson) {
	for (const screen of screens) {
		const { name, end } = screen;
		const page = await open(browser, url, screen);
		const root = await body(page);
		note(await page.evaluate(wrongSizes, [root, tokenSizes(themeJson, end)]), `on ${name}, text is the sizes the tokens give`);
		note(await page.evaluate(listsOutOfLine, root), `on ${name}, a list in a section lines up with the heading above it`);
		note(await page.evaluate(notFullWidth, root), `on ${name}, sections are as wide as the window and the page does not scroll sideways`);
		note(await page.evaluate(heroTooWide, [root, wideSize(themeJson)]), `on ${name}, the hero is the wide width and its photo fills its column`);
		note(await page.evaluate(itemsNotIndented, root), `on ${name}, wrapped list items are indented under their text`);
		await page.close();
	}
}

// The styles that show on an element. The rest either show in some element's box,
// such as padding, or differ between a classic and a block theme where nothing
// on the page depends on them, such as box-sizing.
const visible = ['color', 'background-color', 'background-image', 'font-family', 'font-size', 'font-style', 'font-weight',
	'letter-spacing', 'line-height', 'text-align', 'text-decoration-line', 'text-transform', 'list-style-type', 'list-style-position',
	'border-top-width', 'border-right-width', 'border-bottom-width', 'border-left-width', 'border-top-left-radius',
	'box-shadow', 'object-fit', 'opacity', 'outline-style', 'visibility'];

// An element's box and styles, as one line. Custom properties are left out: they
// show nothing until a style uses them, and that style is compared. Positions
// count from the top of the part described: the header above the body differs
// between themes. Run in the page.
function describeElement(el, [state, root, names]) {
	const style = getComputedStyle(el);
	const { left, top, width, height } = el.getBoundingClientRect();
	const from = el.closest(root).getBoundingClientRect().top;
	const box = [left, top - from, width, height].map((v) => Math.round(v)).join(' ');
	const styles = (names || [...style].filter((name) => !name.startsWith('--'))).map((name) => `${name}:${style.getPropertyValue(name)}`);
	return `${el.tagName.toLowerCase()} "${el.textContent.trim().replace(/\s+/g, ' ').slice(0, 30)}" ${state} [${box}] ${styles.join('; ')}`;
}

async function describe(browser, url, selector) {
	for (const screen of screens) {
		const page = await open(browser, url, screen);
		const root = selector === 'body' ? await body(page) : selector;
		// Only classic themes get the group block's inner container.
		const elements = await page.$$(root.split(',').map((part) => `${selector === 'body' ? '' : `${part}, `}${part} :not(.wp-block-group__inner-container)`).join());
		if (!elements.length) throw new Error(`nothing inside ${root} on ${url}`);
		for (const el of elements) {
			const states = { '': async () => {} };
			if (await el.evaluate((e) => e.matches('a'))) {
				states.focused = () => el.focus();
				states['pointed at'] = async () => { await el.evaluate((e) => e.blur()); await el.hover(); };
			}
			for (const [state, enter] of Object.entries(states)) {
				await enter();
				console.log(`on ${screen.name}: ${await el.evaluate(describeElement, [state, root, selector === 'body' && visible])}`);
			}
			await page.mouse.move(0, 0);
		}
		await page.close();
	}
}

async function editor(browser, url, id, themeJson) {
	// Wide enough that the canvas, beside the sidebars, has the largest sizes.
	const page = await browser.newPage({ viewport: { width: 2000, height: 1000 } });
	await page.goto(`${url}/wp-login.php`);
	await page.fill('#user_login', 'admin');
	await page.fill('#user_pass', 'admin');
	await Promise.all([page.waitForURL('**/wp-admin/**'), page.click('#wp-submit')]);
	await page.goto(`${url}/wp-admin/post.php?post=${id}&action=edit`);
	const canvas = await (await page.waitForSelector('iframe[name="editor-canvas"]')).contentFrame();
	await canvas.waitForSelector('.wp-block-list li');
	note(await canvas.evaluate(wrongSizes, ['.editor-styles-wrapper', tokenSizes(themeJson, 'max')]), 'in the block editor, text is the sizes the tokens give');
	await page.close();
}

(async () => {
	const [mode, ...args] = process.argv.slice(2);
	// Headless Chromium hides scrollbars, which hides sideways scrolling that 100vw causes.
	const browser = await chromium.launch({ ignoreDefaultArgs: ['--hide-scrollbars'] });
	await { look, describe, editor }[mode](browser, ...args);
	await browser.close();
})().catch((error) => {
	console.log(`check-look did not finish: ${error.message}`);
	process.exit(1);
});
