# Workflow: from issue to merged PR

Every change follows this path. Each step ends on its **done when**.

1. **Pick up the issue.** Read it with the `gh` conventions in `issue-tracker.md`, along with the ADRs and glossary it links. Rename the session to `issue: <issue title> - #<n>`.
   _Done when_ you can state what "done" means for the issue in its own words.

2. **Grill if anything is open.** If the issue leaves a decision open, run the `mattpocock-skills:grill-with-docs` skill. Post the settled decisions to the issue as a comment, and update `GLOSSARY.md` or `docs/adr/` as the `mattpocock-skills:domain-modeling` skill says.
   _Done when_ no decision in the issue is left assumed.

3. **Branch.** Work on `issue-<n>-<short-slug>`, cut from an up-to-date `main`.

4. **Build.** Changes to the theme follow `wp-content/themes/mhba/README.md`.
   _Done when_ every "Done when" item in the issue is met.

5. **Check.**
   - `bin/lint`: fast, no WordPress. It runs on every change.
   - `bin/check-theme`: starts WordPress in Docker and checks the theme. Run it when the theme changed.

   CI runs both on every PR, and the PR is not ready while either fails. Block validity in the editor is the one thing neither checks: when a pattern or template changed, open the editor URL `bin/check-theme` prints and confirm that no block shows "This block contains unexpected or invalid content".
   _Done when_ both scripts exit 0 and the editor shows no invalid block.

6. **Open the PR.** Commit with a message that says what changed and why, and ends with `(#<n>)`. Write the PR body with the `mattpocock-skills:pr` skill (`/pr` means this skill), **including when the PR is opened through the app's Create PR button or a generic create-PR command.** Put `Closes #<n>` above the template.
   _Done when_ the PR is open and its body follows the `pr` template.

7. **Review.** Review the branch with the `mattpocock-skills:code-review` skill (`/code-review` means this skill, not Claude Code's built-in one). It checks the change against the repo's standards and against the issue it came from. Fix what it finds.
   _Done when_ every finding is fixed or answered on the PR.

8. **Merge.** The user merges. Afterwards, switch to `main`, pull, and delete the local branch.

9. **Retro (optional).** After a session that hit friction (slow lookups, a mistake a check could have caught, a missing permission), run the `mattpocock-skills:retro` skill. Turn what it finds into its own issue or PR.
