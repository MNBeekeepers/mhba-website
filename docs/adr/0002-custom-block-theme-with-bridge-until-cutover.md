# 2. Custom block theme, with a bridge plugin until a single cutover

Date: 2026-12-04
Status: Accepted

## Context

ADR-0001 keeps the site on WordPress and requires every page to be off Beaver Builder by the end of November 2027. It left open how the design system gets into WordPress.

The live site runs Beaver Builder Theme, a classic theme, with an empty child theme. Its header and footer are Beaver Themer layouts, and nearly all of its published pages are built with Beaver Builder. The newsletters from July 2026 on, and the Swarmed Form page, are built in the block editor. Beaver Builder Theme and Beaver Themer are both part of the Beaver Builder license, so keeping either one would keep the cost we are dropping.

WordPress runs one theme for the whole site. The banquet page has to go live in the new look before the Board approves it, while every other page stays in the old look.

## Decision

- **End state:** a standalone custom block theme kept in this repo, with no parent theme. `theme.json` is the only place the design tokens are defined. Section patterns are files in the theme's `patterns/` folder. Pages are built in the WordPress block editor.
- **Plain files only.** The theme has no npm, Sass or build step. `theme.json`, CSS, and PHP or HTML pattern files are edited and deployed as they are.
- **The design tokens are locked.** The theme turns off custom colors, fonts and sizes in the editor, so editors pick only from the design system and design changes only come through this repo. Fonts are self-hosted in the theme.
- **Section patterns are editable copies by default.** A section pattern is synced only when its content really is shared across pages, such as a sponsor list.
- **Bridge plugin until the cutover.** The block theme is installed on the live site but not switched on. A small temporary plugin loads its design tokens and section patterns into the current site. This lets the banquet page, built in the block editor, show the new look in its body while keeping the current header and footer. The bridge plugin is removed at the cutover.
- **The redesign is one cutover, not page by page.** Replacement pages are built as unpublished drafts on the live site, so the live database stays the only real one. The staging site is refreshed from the live site whenever the full new look needs previewing. The cutover switches on the block theme, publishes the drafts and retires the Beaver Builder pages, along with Beaver Builder, Beaver Themer and Ultimate Addons.
- **Board review happens on the staging site,** on a design system page that shows every design token and section pattern, alongside the banquet page in its full new look.

## Considered options

- **Child theme of Twenty Twenty-Five.** Rejected: WordPress updates to the parent could change the look without anyone touching this repo.
- **Keep the current theme and add a design-system layer on top.** Rejected: it keeps the Beaver Builder license.
- **Copy `theme.json` and the patterns into the current child theme for now.** Rejected: there would be two copies of the design system to keep in step until the cutover.
- **Rebuild pages on staging and push its database to the live site.** Rejected: events, form submissions and the member roster change on the live site in the meantime, and those changes would be lost.

## Consequences

- Until the cutover, the live banquet page mixes the old header and footer with a new-look body. Only the staging site shows the whole new look.
- Unpublished draft pages on the live site look odd if previewed there, because the old theme is still on. Use the staging site to preview them.
- Administrators can still override `theme.json` from the Site Editor in places the lock doesn't cover. Treat any change saved in the database as a bug and move it into the repo.
