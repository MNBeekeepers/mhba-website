# Banquet page

The [banquet page](../../GLOSSARY.md)'s content, kept here so it isn't only in a database. `bin/check-theme` builds the page from these files.

| File | What it holds |
|---|---|
| `excerpt.txt` | The page's excerpt: one sentence describing the banquet, shown in link previews as the description. Paste it into the page's Excerpt box. |
| `content.html` | The page's block markup, to paste into the code editor. Each section is an editable copy of a section pattern, as the editor inserts it: its outer block names the pattern in `metadata.patternName`. |

When the page is created, it also needs:

- **Title:** MHBA Bee Banquet
- **Address:** `/banquet/` (slug `banquet`). Set it and save first, then reload the editor: until the cutover, the [bridge plugin](../../wp-content/plugins/mhba-bridge/README.md) knows the page by its address.
- **Photo:** the markup holds no image. Upload [`banquet-bee-photo.jpg`](../../docs/reference/banquet-bee-photo.jpg), cropped from the banquet graphic beside it, to the Media Library and add it to the hero.
- **Photo's alt text:** "Honey bee carrying yellow pollen, standing on a white daisy". Swapping the photo clears the alt text, so write it again for the new photo.
- **Excerpt:** the sentence in [`excerpt.txt`](excerpt.txt). Link previews use it as the description, so write it by hand: with no excerpt of its own the page has no description.
- **Featured image:** the full graphic, [`banquet-graphic.png`](../../docs/reference/banquet-graphic.png), uploaded to the Media Library and set as the page's featured image. Link previews use it. The theme and the bridge never show it on the page, and the markup never holds it.
- **Template, set last:** "Page with hero". Until the cutover the active theme doesn't have it, so the editor can't offer it. Set it with `wp post meta update <page id> _wp_page_template page-with-hero`. From then until the cutover, `wp post update` refuses to update the page ("Invalid page template"); saving in the editor still works.

After the banquet, replace or remove the page's last section, the registration band; the rest of the page stands without it. It and the auction band above it have different colors so they read as two sections.
