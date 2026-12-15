// Runs validate-blocks.js in the site editor of the WordPress that
// bin/check-theme started, in a headless browser. bin/check-theme runs this in a
// Playwright container; it isn't meant to be run by itself.
//
//   node run-validate-blocks.js <site URL>
//
// Prints what validate-blocks.js prints. Exits non-zero when a block is invalid,
// or when the check could not finish.
const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

(async () => {
	const url = process.argv[2];
	const browser = await chromium.launch();
	const page = await browser.newPage();
	await page.goto(`${url}/wp-login.php`);
	await page.fill('#user_login', 'admin');
	await page.fill('#user_pass', 'admin');
	await Promise.all([page.waitForURL('**/wp-admin/**'), page.click('#wp-submit')]);
	await page.goto(`${url}/wp-admin/site-editor.php`);
	await page.waitForFunction(() => window.wp?.apiFetch && window.wp?.blocks?.getBlockType('core/paragraph'));
	page.on('console', (message) => message.text().startsWith('validate-blocks') && console.log(message.text()));
	const invalid = await page.evaluate(fs.readFileSync(path.join(__dirname, 'validate-blocks.js'), 'utf8'));
	for (const b of invalid || []) console.log(`${b.kind} ${b.name}: ${b.block}: ${b.issue}`);
	await browser.close();
	process.exit(Array.isArray(invalid) && !invalid.length ? 0 : 1);
})().catch((error) => {
	console.log(`validate-blocks did not finish: ${error.message}`);
	process.exit(1);
});
