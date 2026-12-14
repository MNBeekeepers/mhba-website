# Workflow: this repo's overrides

Every change follows [WORKFLOW.md](https://github.com/quilaho/dev-workflow/blob/main/WORKFLOW.md) in quilaho/dev-workflow: its stations, the batch build flow, branches, commits, review and PR. What's yours to type is in its [user-CLAUDE.md](https://github.com/quilaho/dev-workflow/blob/main/user-CLAUDE.md). This file holds only what differs here.

## Check

`bash scripts/check` runs this repo's two checks:

- `bin/lint`: fast, no WordPress.
- `bin/check-theme`: starts WordPress in Docker and checks the theme.

`bin/test-lint` tests `bin/lint` itself against `tests/lint/`. Run it when `bin/lint` changed. For every new rule or fixed rule bug, add a fixture for every way the rule could be fooled, not just the obvious failure.

No script checks block validity in the editor. When a pattern, template or part changed, run `bin/check-theme --keep`, log in to the site editor it prints, and paste `tests/editor/validate-blocks.js` into the browser console. It must report no invalid blocks before the PR is ready.

Which jobs CI runs is in [`.github/workflows/ci.yml`](../../.github/workflows/ci.yml).

## Theme

Changes to design tokens, section patterns or templates follow [`wp-content/themes/mhba/README.md`](../../wp-content/themes/mhba/README.md).

## Deploy

How a merged change gets onto the live site on Cloudways is still open in [#2](https://github.com/MNBeekeepers/mhba-website/issues/2). Until it is decided, a merge deploys nothing.

The staging site, its refresh from the live site, and how the theme and plugins get onto it are in [`docs/staging.md`](../staging.md).
