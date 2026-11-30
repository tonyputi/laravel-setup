# Boost integration

The package uses Boost's native third-party resource format:

```text
resources/boost/
├── guidelines/core.blade.php
└── skills/
    ├── laravel-setup-testing/SKILL.md
    └── laravel-setup-worktrees/SKILL.md
```

These are generic conventions, not application-specific configuration. The package does not copy Boost's built-in Laravel, Livewire, Flux or Tailwind skills.

## Install and select resources

Install `tonyputi/laravel-setup` as a **direct development dependency** of the consuming application. Boost excludes transitive packages from third-party guidance discovery.

Use a supported Boost installation in that application. Boost is optional: resource files alone do not establish compatibility with every Laravel version. In particular, Boost 2.10 requires Illuminate `^11.45.3|^12.41.1|^13.0` and cannot be installed on Laravel 9.

Run:

```bash
php artisan boost:install
```

Select the agents you use, enable guidelines/skills, and select `tonyputi/laravel-setup` in the third-party package list. Keep other existing selections. Review the generated diff before committing it.

For an existing setup, `boost.json` must retain the package in its `packages` array alongside any other selected packages:

```json
{
    "packages": [
        "tonyputi/laravel-setup"
    ]
}
```

This is a fragment, **not** a replacement for the project's entire `boost.json`. A non-interactive update does not opt a newly discovered package in automatically. Use the interactive installer when adopting the package, changing selected skills or selecting newly added resources.

## Update

Update the dependency through the consuming project's normal Composer review process, then regenerate the resources already selected:

```bash
composer update tonyputi/laravel-setup
php artisan boost:update --no-discover --no-interaction
```

Review the dependency and generated-file diffs together. Commit the application's lockfile and generated resources according to its conventions. There is no install/update hook in this package that silently changes an application's files.

Boost may choose environment-specific guidance, such as Herd instructions. Generate resources in the intended project environment and follow its existing generation command rather than copying another application's environment values.

## Project customization

Keep custom guidelines in `.ai/guidelines` and skills in `.ai/skills`. A local skill with the same name overrides the package skill; use this deliberately when a project needs to own its behavior. Shared skill names use the `laravel-setup-` prefix to avoid collisions with existing project skills.

Do not edit generated agent files or vendor resources. Shared improvements belong in this package; local exceptions stay in the consuming application.

This resource integration does not install a project updater, configure workflows, create worktrees, migrate databases or deploy applications.

## Reference

- [Third-party guidelines](https://laravel.com/docs/13.x/boost#third-party-package-ai-guidelines)
- [Third-party skills](https://laravel.com/docs/13.x/boost#third-party-package-skills)
- [Keeping resources updated](https://laravel.com/docs/13.x/boost#keeping-boost-resources-updated)
