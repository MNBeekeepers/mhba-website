# MHBA bridge plugin

**Temporary. Remove this plugin at the cutover.** Once the mhba theme is switched on it does nothing, so the cutover can switch the theme on first and remove the plugin after. See [ADR-0002](../../../docs/adr/0002-custom-block-theme-with-bridge-until-cutover.md) and the [glossary](../../../GLOSSARY.md).

Until the cutover, the live site runs Beaver Builder Theme. This plugin loads the design system from the mhba theme, which is installed but not switched on, so the banquet page can show the new look in its body. **The banquet page is the only page it changes:** the top-level page with the slug `banquet`. Every other page and post, and its editor, is the same with the plugin as without it, including the newsletters built in the block editor. On the banquet page it loads:

- **Design tokens.** It reads the mhba theme's `theme.json` and loads its settings: the preset CSS variables and classes, the Roboto Slab font faces, served from the mhba theme, and, in the editor, the editor lock.
- **Section patterns.** It registers the mhba theme's patterns and their "MHBA" category, for the banquet page's editor only. No other page is offered them.
- **The new look, in the page's body.** It wraps the content in `<div class="mhba-new-look">` and applies `theme.json`'s styles inside it. The Beaver Themer header and footer are outside it.
- **Making up for Beaver Builder Theme's styles,** so the body looks as it does with the mhba theme on. The theme makes a `rem` 10px, so the bridge's styles are in `px`, at 16px to the `rem`. The theme's own block styles all hang on the body class `has-blocks`, so the bridge takes that class off the page. Its styles load last and outrank the theme's link and button styles.
- **The new look in the block editor.** The editor's canvas gets the same styles, scoped to the canvas, so the page looks there as it will on the site.
- **Room for the hero.** When the page's first block is a hero section pattern (`mhba/hero`, or a variant named `mhba/hero-*`), it lets what Beaver Builder Theme puts around the content be as wide as the window, so full-width sections reach its edges without sideways scrolling.
- **One main heading.** Beaver Builder Theme prints the page title as an `<h1>` above the content, and a hero has an `<h1>` of its own. When the page opens with a hero, it hides the theme's title.
- **The "Page with hero" template.** It lets the page have the mhba theme's template before that theme is on, so the editor offers it and a save doesn't reset it.
- **Share tags.** It loads the mhba theme's `inc/share-tags.php`, which prints `og:title`, `og:description` and `og:image` so a shared link shows a preview. It skips the file if the installed theme is older and lacks it, and never loads it once the theme is on, because the theme loads it itself.

A draft counts as the banquet page once its address is set to `banquet` and saved. A Beaver Builder layout at that address keeps the old look.

It has no settings and nothing of its own to change: the new look is changed in the mhba theme. `bin/check-theme` checks the plugin under a bare classic theme in `tests/bridge/old-look`, which stands in for Beaver Builder Theme and has a copy of its styles that reach the page's body. If the live theme is updated or its settings change, compare them with that copy.
