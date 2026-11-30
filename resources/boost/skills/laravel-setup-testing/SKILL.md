---
name: laravel-setup-testing
description: >-
  Use when planning, writing, debugging or running tests in a Laravel project.
  Check the project's actual test commands and isolation before execution.
---

# Shared testing workflow

## Find the project's contract

1. Read project instructions and project-specific testing skills first.
2. Inspect `composer.json`, the test configuration and nearby tests. Confirm the installed runner and framework versions; do not assume Pest, PHPUnit, browser tests or static analysis are installed.
3. Use the existing test and lint commands. Do not replace application-specific hooks or introduce tooling just to match another project.

## Protect runtime data

- Before tests that reset or migrate a database, confirm the effective test connection, including environment overrides. It must be disposable and separate from runtime or external data.
- Do not copy a production or developer database to make a fixture. Use factories, synthetic records and the project's isolation conventions.
- Fake external boundaries, not the application behavior under test. Preserve error handling and validation.
- Stop if a command could use an external database, live service or unclear environment. Do not infer safety solely from an environment filename.

## Cover behavior

- For a bug, reproduce the failure with a regression test when feasible, then fix it.
- Assert observable results and important failure modes. Include publication/authorization boundaries, ordering and relationship loading when the changed behavior depends on them.
- Match local reset traits and fixture conventions. Do not enable a global database reset or rewrite test setup as an unrelated change.
- Pure copy or visual changes do not need artificial backend tests. Use the project's established browser verification when the affected UI requires it.

## Verify and report

- Run focused tests during implementation, then the project's required delivery checks.
- Use the existing build, formatter and browser tools only when relevant. Do not install browsers or new dependencies without approval.
- Report exact commands, observed results, skipped checks and remaining risks. Never skip or weaken a failing check to obtain a green result.
