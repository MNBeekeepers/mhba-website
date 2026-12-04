# MHBA theme

The block theme behind the new look for mnbeekeepers.com. It has no parent theme. See [ADR-0002](../../../docs/adr/0002-custom-block-theme-with-bridge-until-cutover.md) and the [glossary](../../../GLOSSARY.md).

There's no build step. You edit the files and they're deployed as they are.

| Path | What it holds |
|---|---|
| `theme.json` | Every design token (colors, fonts, type sizes, spacing, page widths) and the editor lock. This is the only place tokens are defined. |
| `patterns/` | Section patterns, one file each, all in the "MHBA" category. |
| `templates/`, `parts/` | Page templates and the header and footer. |
| `assets/fonts/` | Self-hosted fonts. Nothing loads from Google Fonts. |
| `functions.php` | Hides core and remote patterns, and registers the pattern category. |

## Design tokens

The token values are placeholders until the Board approves the new look. The slugs are permanent, because patterns and saved pages refer to them:

- **Colors** are named by role: `base`, `contrast`, `primary`, `secondary`, `accent`, `muted`, `subtle`. Never name a color by its hue. The Board may change the hue, and the slug has to stay true.
- **Type sizes:** `small`, `medium`, `large`, `x-large`, `xx-large`.
- **Spacing:** `20` to `80`.
- **Fonts:** `heading` and `body`.

To change the look, change a value, not a slug. To add a token, add it to `theme.json` and show it on the design system page.

Editors can only pick tokens. Custom colors, gradients, duotone, font sizes, spacing, line-height and borders are all turned off. If an administrator saves a style change in the Site Editor, that's a bug: move the change into this repo.

## Writing a section pattern

Until the cutover, the bridge plugin loads these patterns into the live site while Beaver Builder Theme is still the active theme. So every pattern must work without this theme being switched on:

1. **Use core blocks and token references only.** Colors, sizes and spacing come from presets, such as `"backgroundColor":"secondary"` or `var:preset|spacing|50`. Never use raw values or theme CSS classes. If a pattern really needs extra CSS, put it in `theme.json` under `styles.blocks`, not in a stylesheet.
2. **Don't bundle images.** `get_theme_file_uri()` would point at the wrong theme under the bridge. Give the section a token color, and let editors add images from the Media Library.
3. **Use the header fields.** Give every pattern `Slug: mhba/<name>` and `Categories: mhba`.
4. **Make it an editable copy by default.** Make a pattern synced only when its content really is shared across pages, such as a sponsor list.

Editors fill patterns with content but don't restyle them.

## Checking it

`bin/lint` enforces the token and pattern rules above. `bin/check-theme` switches the theme on in a throwaway WordPress and checks the token slugs, the lock and the front end. `bin/check-theme --keep` leaves it running, so you can check block validity in the editor. CI runs both on every PR.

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
