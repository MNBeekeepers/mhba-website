# Coding standards

Review applies every rule below to the diff. The process itself is [WORKFLOW.md](https://github.com/quilaho/dev-workflow/blob/main/WORKFLOW.md); this file says where this repo's own rules live and how its code is written.

## One home per meaning

Each rule, term or decision is written in exactly one file; every other file links to it.

| Text | Its home |
| --- | --- |
| How the theme is built: tokens, section patterns, templates | [`wp-content/themes/mhba/README.md`](wp-content/themes/mhba/README.md) |
| How this repo departs from or adds to WORKFLOW.md | [`docs/agents/workflow.md`](docs/agents/workflow.md) |
| Why a decision was made | [`docs/adr/`](docs/adr/) |
| What a term is | [`GLOSSARY.md`](GLOSSARY.md) |
| What changed in a theme release | [`wp-content/themes/mhba/CHANGELOG.md`](wp-content/themes/mhba/CHANGELOG.md) |
| What the bridge plugin does until the cutover | [`wp-content/plugins/mhba-bridge/README.md`](wp-content/plugins/mhba-bridge/README.md) |
| What changed in a bridge plugin release | [`wp-content/plugins/mhba-bridge/CHANGELOG.md`](wp-content/plugins/mhba-bridge/CHANGELOG.md) |
| What the staging mail catcher does | [`wp-content/mu-plugins/README.md`](wp-content/mu-plugins/README.md) |
| Where the staging site is, and how it is refreshed and locked down | [`docs/staging.md`](docs/staging.md) |

## Theme

A theme rule that a script can check is checked by `bin/lint` or `bin/check-theme`, not left to review. A rule added to `bin/lint` comes with its fixtures in `tests/lint/`.

## Scripts

- Bash, starting with a comment that says what the script does and how to run it.
- `set -uo pipefail` at least; `-e` only when no step is meant to fail without stopping the script.
- A check that something is left unchanged compares the whole output, before and after. Its fixtures use what the real pages use: look at them first. Each difference it accepts is named, with the reason it changes nothing a visitor sees.
- A check prints what failed and exits non-zero; it never passes on a step that didn't run.
