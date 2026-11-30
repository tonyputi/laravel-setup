---
name: laravel-setup-worktrees
description: >-
  Use before creating, preparing or removing an isolated Git worktree for a
  Laravel project. Preserve runtime data and follow project setup scripts.
---

# Shared worktree workflow

## Inspect before creating

- Read project instructions and worktree-specific skills. Prefer their existing setup and teardown scripts.
- Check the repository root, branch and working-tree status. Preserve unrelated changes.
- Confirm the issue and branch naming convention. Do not switch, reset or clean another checkout.
- If using `.worktrees/`, confirm Git ignores it before creation and that it is not a symlink. Do not introduce a second worktree convention where the project already has one.

## Prepare disposable state

- Install dependencies from the project's lockfiles using its documented commands. Do not copy dependency directories from another checkout.
- Review setup commands before running them. A generic `composer setup` may generate keys or run migrations; execute it only when its effects are understood and authorized for this disposable checkout.
- Use a fresh local environment and disposable database when required. Never copy credentials, application keys, private databases or live environment files.
- Do not inherit application or database environment overrides without checking their effect. Stop if the target database or service is unclear.
- A failed setup is evidence to inspect, not permission to force-remove or overwrite the worktree.

## Verify tooling in the checkout

- Start the coding agent from the prepared worktree. Confirm its working directory and the selected project's resources.
- Where Boost is installed, verify MCP/resource discovery in this checkout without changing global agent settings or granting trust automatically.
- Do not start a second application server if the project's local serving tool already serves the checkout.

## Remove only disposable state

- Require task-specific approval and follow project teardown rules. Check worktree registration, the expected branch, merge status and valuable ignored files before removal.
- Do not use force, bypass failed safety checks, follow symlinked data paths or delete a database outside the worktree.
- A squash/rebase merge can fail an ancestry check. Stop and resolve the ambiguity instead of assuming the work is disposable.
