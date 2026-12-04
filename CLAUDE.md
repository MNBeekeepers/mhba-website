# mnbeekeepers.com rebuild

Reimplementation of the website at mnbeekeepers.com. The current site is WordPress on Cloudways, fronted by Cloudflare services, and its pages are built with Beaver Builder. Beaver Builder is being phased out to drop its license cost, so the new site is built without it. The site stays on WordPress (it is easy for a future volunteer to manage), and every page must be moved off Beaver Builder before its license expires at the end of November 2027. See `docs/adr/0001-stay-on-wordpress-replace-beaver-builder.md`.

Current priorities, in order:

1. A design system for the new site.
2. A single page for the annual banquet. The current site has no banquet page; this one goes live on the current site before board approval, and also serves as the preview of the new look for the Board. Expect its styling to change as the design system is worked through with the Board, so keep the page's styling driven by the design system rather than hard-coded.

## Agent skills

### Issue tracker

Issues are tracked in GitHub Issues on `MNBeekeepers/mhba-website`, via the `gh` CLI. See `docs/agents/issue-tracker.md`.

### Triage labels

Default five-role vocabulary (`needs-triage`, `needs-info`, `ready-for-agent`, `ready-for-human`, `wontfix`). See `docs/agents/triage-labels.md`.

### Domain docs

Single-context: `GLOSSARY.md` + `docs/adr/` at the repo root. See `docs/agents/domain.md`.

### Workflow

Every change goes issue → branch → `bin/lint` / `bin/check-theme` → PR → review. See `docs/agents/workflow.md`. Every PR body is written with the `mattpocock-skills:pr` skill, including PRs opened from the app's Create PR button. Reviews use the `mattpocock-skills:code-review` skill.

### Theme

Before changing design tokens, section patterns or templates, read `wp-content/themes/mhba/README.md`.
