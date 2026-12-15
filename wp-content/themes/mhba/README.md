# MHBA theme

The block theme behind the new look for mnbeekeepers.com. It has no parent theme. See [ADR-0002](../../../docs/adr/0002-custom-block-theme-with-bridge-until-cutover.md) and the [glossary](../../../GLOSSARY.md).

There's no build step. You edit the files and they're deployed as they are.

| Path | What it holds |
|---|---|
| `theme.json` | Every design token (colors, fonts, type sizes, spacing, page widths) and the editor lock. This is the only place tokens are defined. |
| `patterns/` | Section patterns, one file each, all in the "MHBA" category. |
| `templates/`, `parts/` | Page templates and the header and footer. `page` shows the page title. "Page with hero" hides it, for pages that open with the hero, which carries the page's heading. |
| `assets/fonts/` | Self-hosted fonts. Nothing loads from Google Fonts. |
| `inc/share-tags.php` | The share tags: `og:title`, `og:description` and `og:image` on pages, from the title, the hand-written excerpt and the featured image, so a shared link shows a preview. A tag with nothing behind it is left out, and a password-protected page's excerpt stays private. `functions.php` loads it; until the cutover the bridge loads it instead, for the new-look pages only. |
| `functions.php` | Hides core and remote patterns, registers the pattern category, loads the share tags, and prints the footer's copyright line (the current year, and the privacy page link from Settings → Privacy). |

## Design tokens

The token values are placeholders until the Board approves the new look. The slugs are permanent, because patterns and saved pages refer to them:

- **Colors** are named by role, never by hue. The Board may change the hue, and the slug has to stay true. Each role is a job:

  | Slug | Its job |
  |---|---|
  | `base` | The page background. |
  | `contrast` | Body text. |
  | `primary` | Links and other interactive text. |
  | `secondary` | Headings, and dark surfaces such as bands and the footer. |
  | `accent` | Calls to action, such as buttons, and highlights on dark surfaces. |
  | `muted` | Secondary text, such as captions and dates. |
  | `subtle` | Light surfaces, such as the header and quiet bands. |

  Whatever hue the Board picks for a role fills that job. Use a color for its job, not for its hue.
- **Type sizes:** `small`, `medium`, `large`, `x-large`, `xx-large`.
- **Spacing:** `20` to `80`.
- **Fonts:** `heading` and `body`.

To change the look, change a value, not a slug. To add a token, add it to `theme.json` and show it on the design system page.

Editors can only pick tokens. Custom colors, gradients, duotone, font sizes, spacing, line-height and borders are all turned off. If an administrator saves a style change in the Site Editor, that's a bug: move the change into this repo.

## Writing a section pattern

Until the cutover, the [bridge plugin](../../plugins/mhba-bridge/README.md) loads these patterns into the live site while Beaver Builder Theme is still the active theme. So every pattern must work without this theme being switched on:

1. **Use core blocks and token references only.** Colors, sizes and spacing come from presets, such as `"backgroundColor":"secondary"` or `var:preset|spacing|50`. Never use raw values or theme CSS classes. If a pattern really needs extra CSS, put it in `theme.json` under `styles.blocks`, not in a stylesheet. Under the bridge, `styles.elements` and `styles.blocks` only apply on new-look pages, so the Beaver Builder pages keep the old look; only the presets load site-wide. The bridge also leaves out the page's side padding and any block gap a pattern sets, so space a section with padding on its own blocks.
2. **Don't bundle images or other assets.** Theme-relative paths, such as `get_theme_file_uri()` or `file:./`, resolve against the active theme, which is the wrong theme under the bridge. Give the section a token color, and let editors add images from the Media Library. The one exception is the fonts in `theme.json`: the bridge registers those itself, using this theme's URL.
3. **Use the header fields.** Give every pattern `Slug: mhba/<name>` and `Categories: mhba`.
4. **Lock it to content only.** Give the pattern's outer block `"templateLock":"contentOnly"`, so editors can change its text, links and images but not its styles or structure.
5. **Make it an editable copy by default.** Make a pattern synced only when its content really is shared across pages, such as a sponsor list.

Editors fill patterns with content but don't restyle them.

## Checking it

`bin/lint` enforces the token and pattern rules above, including the content-only lock. `bin/check-theme` switches the theme on in a throwaway WordPress and checks the token slugs, the lock and the front end, then checks the [bridge plugin](../../plugins/mhba-bridge/README.md). `bin/check-theme --keep` leaves it running, so you can check block validity in the editor with `tests/editor/validate-blocks.js`. What CI runs is in [`ci.yml`](../../../.github/workflows/ci.yml).

## Trying it locally

To keep a WordPress of your own running, from the repo root:

```bash
docker compose up -d
```

```bash
docker compose run --rm cli wp core install --url=http://localhost:8080 --title=MHBA --admin_user=admin --admin_password=admin --admin_email=admin@example.com --skip-email
```

```bash
docker compose run --rm cli wp theme activate mhba
```

Then open http://localhost:8080/wp-admin and log in with admin / admin. `docker compose down -v` removes everything.

## Fonts

Roboto Slab (headings) is licensed under Apache 2.0; see `assets/fonts/LICENSE-roboto-slab.txt`. Body text uses the system font stack, so there are no font files for it.
