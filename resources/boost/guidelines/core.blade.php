# Shared Laravel project setup

This package supplies shared project conventions through Boost. Follow the consuming application's instructions and installed package versions; do not copy another application's stack.

- Read the project's `composer.json`, `package.json`, existing commands and local rules before changing its setup. Preserve application-specific hooks and dependencies.
- Keep custom guidelines in `.ai/guidelines`, custom skills in `.ai/skills`, and project decisions in the project's canonical rule files. Use Boost to regenerate agent resources; do not edit generated agent files or files in `vendor`.
- Load `laravel-setup-testing` when writing or running tests and `laravel-setup-worktrees` before preparing or removing an isolated checkout. Project-specific skills and scripts remain authoritative.
- Treat package-owned templates and project-owned configuration separately. Preview setup changes, preserve local edits, and stop on conflicts rather than forcing an update.
- Never copy credentials, production environments or databases into a new checkout. Installing dependencies or refreshing guidance does not authorize migrations, key regeneration, deployments or infrastructure changes.
- Verify the smallest relevant checks and report what was actually run. A successful metadata check does not establish PHP, Laravel or application compatibility.
