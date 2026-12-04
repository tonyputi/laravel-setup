# Laravel Setup

## Scope

- This is a reusable Composer package, not a Laravel application. Do not assume that Artisan, a database, a web server or frontend tooling exists here.
- Keep the base independent of application stacks. Boost integration is optional; do not require Boost, Filament, Livewire, Nova or a Laravel upgrade merely to install the package.
- Support existing and new projects through explicit compatibility checks. Do not infer compatibility from dependency constraints alone.

## Shared resources

- Keep package-owned AI guidance in `resources/boost/guidelines` and skills in `resources/boost/skills`. Use Boost's third-party discovery and generation instead of copying generated agent output.
- Namespace shared skills with `laravel-setup-` to avoid replacing a project's existing skills.
- Do not commit generated `.pi`, `.claude` or consumer `AGENTS.md` files, global agent configuration, application-specific rules or copied commercial templates.
- Keep project overrides in the consuming application's `.ai` directories. Package updates must not overwrite them.

## Implementation and verification

- Add commands and dependencies only when a current feature needs them. Do not add empty service providers, configuration or test scaffolding.
- Run `composer install`, `composer ci`, YAML lint for changed workflow/configuration files, and `git diff --check` for applicable changes.
- New runtime logic needs regression tests and supported-version checks; metadata validation alone is not evidence of framework compatibility.
- Test resource discovery and regeneration in a disposable consumer. Do not install/update dependencies or regenerate resources in an existing application without task-specific authorization.
- Setup/update operations must support preview, preserve local changes, and refuse unsafe paths. Never follow a managed symlink outside the project or automatically adopt an existing untracked file.
- Do not migrate databases, regenerate existing application keys, deploy, create infrastructure or publish releases as a side effect of installation or update.

## Delivery

- Keep existing required check names stable, especially `Lint / yamllint`. Required checks must run for every PR.
- Repository protections and GitHub settings belong to `tonyputi/terraform`; do not manage them from package code.
- Any future release automation must create tags/releases without writing commits back to protected `main`. Publishing, Packagist registration and merging require explicit operator approval.
