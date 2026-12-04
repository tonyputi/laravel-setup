# Laravel Setup

A shared Composer package for maintaining Laravel project conventions without copying an application skeleton.

## Scope

The package is the common home for reusable project tooling and AI resources. Application dependencies, local rules, credentials and infrastructure remain in their own projects.

The current package baseline has no runtime or framework dependencies. It does **not** yet provide installer, updater or deployment commands. Runtime compatibility will be established with the features and tests that need it. Boost is optional and has its own PHP/Laravel requirements.

## Development installation

No stable release or Packagist registration is provided yet. After the package metadata is available on `main`, a development consumer can use the VCS repository:

```bash
composer config repositories.laravel-setup vcs https://github.com/tonyputi/laravel-setup
composer require --dev tonyputi/laravel-setup:dev-main
```

Review the selected commit and commit the consumer's lockfile. This installs a dependency only: it does not configure Boost, change workflows or run setup commands. Resources shipped by the package must be selected through the consumer's supported Boost installation.

Keep custom project guidance and skills in the consuming application's `.ai` directories. Do not edit generated agent files or files inside `vendor`.

## Contributing

Agent-facing repository instructions are in [AGENTS.md](AGENTS.md). Create a focused issue and PR; a human reviews and merges changes.

Run the existing checks:

```bash
composer install
composer ci
yamllint .github
actionlint
git diff --check
```

CI validates Composer metadata and YAML. Runtime tests must accompany runtime features; no PHP/Laravel application compatibility is claimed by these metadata checks.

Dependabot checks Composer and GitHub Actions weekly. Native auto-merge availability does not approve or merge a PR automatically. Releases and Packagist publication are not configured.

## License

[MIT](LICENSE) © 2026 Filippo Sallemi.
