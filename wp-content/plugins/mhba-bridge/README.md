# MHBA bridge plugin

**Temporary. Remove this plugin at the cutover.** Once the mhba theme is switched on it does nothing, so the cutover can switch the theme on first and remove the plugin after. See [ADR-0002](../../../docs/adr/0002-custom-block-theme-with-bridge-until-cutover.md) and the [glossary](../../../GLOSSARY.md).

Until the cutover, the live site runs Beaver Builder Theme. This plugin loads the design system from the mhba theme, which is installed but not switched on, so the banquet page can show the new look in its body:

- **Design tokens, on every page.** It reads the mhba theme's `theme.json` and loads its settings: the preset CSS variables and classes, the editor lock, and the Roboto Slab font faces, served from the mhba theme. They change nothing that doesn't use them, so Beaver Builder pages keep the old look.
- **Section patterns.** It registers the mhba theme's patterns and their "MHBA" category.
- **The new look, in the body of block-editor pages only.** On a page built in the block editor (one with blocks, or an empty one such as a new page, that isn't a Beaver Builder layout), it wraps the content in `<div class="mhba-new-look">` and applies `theme.json`'s styles inside it. The Beaver Themer header and footer are outside it. Posts keep the old look.
- **One main heading on pages that open with a hero.** Beaver Builder Theme prints the page title as an `<h1>` above the content, and a hero has an `<h1>` of its own. When such a page's first block is a hero section pattern (`mhba/hero`, or a variant named `mhba/hero-*`), it hides the theme's title. Every other page and post keeps its title.
- **Share tags, on the same pages.** It loads the mhba theme's `inc/share-tags.php`, which prints `og:title`, `og:description` and `og:image` so a shared link shows a preview, for the new-look pages only. Beaver Builder pages and posts get none. It skips the file if the installed theme is older and lacks it, and never loads it once the theme is on, because the theme loads it itself.
- **The new look in the block editor, for the same pages.** Editing such a page, the block editor's canvas gets the same styles, scoped to the canvas, so the page looks there as it will on the site. Posts and Beaver Builder layouts keep the old look in the editor too.

It has no settings and nothing of its own to change: the new look is changed in the mhba theme. `bin/check-theme` checks the plugin under a bare classic theme in `tests/bridge/old-look`, which stands in for Beaver Builder Theme.
