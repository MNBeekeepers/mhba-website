// Lists every invalid block in the mhba theme's templates, template parts and
// section patterns, and in the banquet page, the way the editor sees them.
//
// Run `bin/check-theme --keep`, log in to the site editor it prints
// (admin / admin), open the browser console and paste this whole file. It
// parses each template and part whose theme is mhba, and each pattern whose
// name starts with mhba/, and the page at the slug banquet, which
// bin/check-theme builds from pages/banquet/, with wp.blocks.parse, and walks
// every block's isValid. A block the editor does not know (core/missing) counts
// as invalid.
//
// It ends with "validate-blocks: no invalid blocks in N items" when all is
// well, or a table of the invalid blocks.
(async () => {
	const { apiFetch, blocks } = window.wp || {};
	if (!apiFetch || !blocks) {
		console.error('validate-blocks: run this in the WordPress editor, where wp.apiFetch and wp.blocks exist');
		return;
	}

	const items = [];
	for (const kind of ['templates', 'template-parts']) {
		const found = await apiFetch({ path: `/wp/v2/${kind}?context=edit` });
		for (const t of found.filter((t) => t.theme === 'mhba')) {
			items.push({ kind, name: t.slug, content: t.content.raw });
		}
	}
	const patterns = await apiFetch({ path: '/wp/v2/block-patterns/patterns' });
	for (const p of patterns.filter((p) => p.name.startsWith('mhba/'))) {
		items.push({ kind: 'pattern', name: p.name, content: p.content });
	}
	const pages = await apiFetch({ path: '/wp/v2/pages?slug=banquet&context=edit' });
	if (!pages.some((p) => p.content.raw.trim())) {
		console.error('validate-blocks: the banquet page is missing or empty; did bin/check-theme build it?');
		return;
	}
	for (const p of pages) items.push({ kind: 'page', name: p.slug, content: p.content.raw });

	// Each validation issue is a printf-style message and its values. The
	// generic "Block validation failed" issue only dumps both markups, so skip it.
	const describe = (issues) => issues
		.filter((v) => !String(v.args?.[0]).startsWith('Block validation failed'))
		.map((v) => (v.args ? window.wp.i18n.sprintf(...v.args) : String(v)))
		.join(' ');
	const invalid = [];
	const walk = (item, list, path) => list.forEach((block, i) => {
		const where = `${path}${path ? ' > ' : ''}${block.name}[${i}]`;
		if (!block.isValid || block.name === 'core/missing') {
			const issue = describe(block.validationIssues || []);
			invalid.push({ kind: item.kind, name: item.name, block: where, issue });
		}
		walk(item, block.innerBlocks || [], where);
	});
	for (const item of items) walk(item, blocks.parse(item.content), '');

	if (!items.length) {
		console.error('validate-blocks: found no mhba templates, parts or patterns; is the mhba theme active?');
	} else if (invalid.length) {
		console.error(`validate-blocks: ${invalid.length} invalid block(s) in ${items.length} items`);
		console.table(invalid);
	} else {
		console.log(`validate-blocks: no invalid blocks in ${items.length} items`);
	}
	return invalid;
})();
