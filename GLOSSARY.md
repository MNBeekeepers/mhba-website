# mnbeekeepers.com

The website of the Minnesota Hobby Beekeepers Association, being rebuilt in WordPress without Beaver Builder.

## Design

**Design system**:
The site's design tokens together with its section patterns. Pages in the new look are built only from these.
_Avoid_: Style guide, theme (the theme is where the design system lives, not the design system itself)

**Design token**:
A single named design value: a color, font, type size, spacing step or page width.
_Avoid_: Variable, setting, style

**Section pattern**:
A reusable, pre-designed page section (for example a hero, event details, a call-to-action band, a sponsor list) that editors fill with content but do not restyle.
_Avoid_: Block, module, row, component

**Synced section pattern**:
A section pattern whose content is shared, so changing it on one page changes it on every page that uses it (for example a sponsor list). Section patterns are not synced unless their content really is shared.
_Avoid_: Reusable block, global block

**New look**:
The visual design defined by the design system, still subject to Board approval.
_Avoid_: Redesign, new theme

**Old look**:
The current visual design of the site, produced by Beaver Builder and its theme.
_Avoid_: Legacy design

**Design system page**:
A page on the staging site showing every design token and section pattern, where the Board reviews the design system.
_Avoid_: Style guide, pattern library

**Redesign**:
Replacing the whole site's old look with the new look, including its header, footer and page layouts, in a single cutover rather than page by page.
_Avoid_: Migration, refresh

**Cutover**:
The moment the live site switches from the old look to the new look, all at once.
_Avoid_: Launch, go-live, switchover

## Pages

**Beaver Builder page**:
A page whose layout is built with Beaver Builder and shown in the old look. Every page must stop being one before the end of November 2027.
_Avoid_: Legacy page, old page

**Banquet page**:
The single page for the annual banquet; the first page in the new look and the Board's preview of it. The same page is updated for each year's banquet rather than replaced. It links to the banquet's ticketing page instead of taking registrations itself.
_Avoid_: Banquet landing page, event page

**Ticketing page**:
The page on Zeffy where people register and pay for the banquet. It holds the attendee list; the site only links to it.
_Avoid_: Registration form, signup page

## Sites

**Live site**:
mnbeekeepers.com as the public sees it.
_Avoid_: Production, prod

**Staging site**:
A private copy of the live site where the full new look is previewed, by the Board among others, before it reaches the live site.
_Avoid_: Dev site, test site, preview site

**Staging refresh**:
Copying the live site's files and database over the staging site. Never the reverse.
_Avoid_: Sync, push, pull

## People

**Editor**:
A volunteer who changes page content (text, images, dates) in WordPress admin, without code and without creating new styles.
_Avoid_: Admin, author, content manager

**Board**:
The association's board of directors, who approve the new look.
