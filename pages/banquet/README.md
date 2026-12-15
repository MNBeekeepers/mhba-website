# Banquet page

The [banquet page](../../GLOSSARY.md)'s content, kept here so it isn't only in a database. `bin/check-theme` builds the page from these files.

| File | What it holds |
|---|---|
| `excerpt.txt` | The page's excerpt: one sentence describing the banquet, shown in link previews as the description. Paste it into the page's Excerpt box. |
| `content.html` | The page's block markup, to paste into the code editor. Each section is an editable copy of a section pattern, as the editor inserts it: its outer block names the pattern in `metadata.patternName`. |

When the page is created, it also needs:

- **Title:** MHBA Bee Banquet
- **Address:** `/banquet/` (slug `banquet`)
- **Template:** "Page with hero". Until the cutover the active theme doesn't have it, so the editor can't offer it. Set it with `wp post meta update <page id> _wp_page_template page-with-hero`.
- **Photo:** the markup holds no image. Upload [`banquet-bee-photo.jpg`](../../docs/reference/banquet-bee-photo.jpg), cropped from the banquet graphic beside it, to the Media Library and add it to the hero.
- **Photo's alt text:** "Honey bee carrying yellow pollen, standing on a white daisy". Swapping the photo clears the alt text, so write it again for the new photo.
- **Excerpt:** the sentence in [`excerpt.txt`](excerpt.txt). Link previews use it as the description, so write it by hand: with no excerpt of its own the page has no description.
- **Featured image:** the full graphic, [`banquet-graphic.png`](../../docs/reference/banquet-graphic.png), uploaded to the Media Library and set as the page's featured image. Link previews use it. The theme and the bridge never show it on the page, and the markup never holds it.

The page ends with two call-to-action bands: the auction band (`subtle`) and the registration band (`accent`, the color for calls to action, with a `secondary` button so it shows on it). The registration band is the last section and the closing Register button's home, so after the banquet an editor can replace or remove it without touching the rest. The two colors differ so the bands read as separate sections, and neither is `secondary`, so the last band doesn't run into the footer, with or without the registration band.
