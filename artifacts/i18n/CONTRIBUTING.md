# Contributing to Ugarit I18n Artifact

Thank you for contributing to `ugarit-artifacts/i18n`.

## Scope

Changes here are languages, locales, the database locale resolver, and the preference routes. Territorial data belongs to `ugarit-artifacts/geography`. Translatable model behavior belongs to `Heritage\Database\Eloquent\Concerns\Translatable`. Do not copy those types back into this artifact.

A new column follows the schema in [SCHEMA.md](SCHEMA.md):

* A value that changes per locale is `->translatable()` inside `Schema::createTranslatable()` (or `Schema::tableTranslatable()` on an existing table) and is listed on the model's `$translatable`.
* A stable identifier stays on the main table. Language `code` is that identifier. A locale has no code column.
* A parent link uses `foreignId()->constrained()`, and `nullOnDelete()` only when the child may outlive the parent, as `locales.country_id` does.

## Standards

* Conventional Commits: `feat(locales): store an optional country`.
* Format with `vendor/bin/pint`.
* Run `php scribe test` from the host application before opening a pull request.

## Pull requests

One logical change per pull request. Say which tables move, and update [SCHEMA.md](SCHEMA.md) in the same change when a migration adds, drops, or retypes a column.
