# Installation

Integrate `ugarit-artifacts/i18n` into a host Ugarit application. The package does not boot by itself.

## Requirements

| Requirement | Notes |
| :--- | :--- |
| **PHP** | ^8.3 |
| **`ugarit/framework`** | ^1.00.00 |
| **`countries` table** | `locales.country_id` references it. A locale may leave the column null |

Versions match `composer.json`. Geography is not a Composer requirement of this package. The locales migration still creates the foreign key, so `countries` has to exist before that migration runs.

## Require the package

From the host application:

```bash
composer require "ugarit-artifacts/i18n:^2.00.00"
```

In this monorepo the Vue lab already path-repositories `artifacts/*` and requires `ugarit-artifacts/i18n`.

The kernel discovers `Ugarit\Artifacts\I18n\Providers\I18nServiceProvider` from `art.php` and from the Composer `extra.ugarit.providers` entry. That provider binds `DatabaseLocaleResolver` and the kernel loads migrations, `routes/web.php`, and `lang/` by convention.

## Migrate

```bash
php scribe migrate
```

Boot the application so the i18n provider is registered before this runs. `Schema::createTranslatable()` then stores `locale_id` on translation tables. A migration that runs without the resolver stores a `locale` string instead.

This creates the four tables in [SCHEMA.md](SCHEMA.md): `languages`, `language_translations`, `locales`, and `locale_translations`. On PostgreSQL it also creates the two partial unique indexes on `locales`.

Confirm the locale column before relying on the schema:

```sql
-- expect locale_id, not locale
-- on locale_translations, expect translated_locale_id for the parent
```

## Seed

`LanguageSeeder` inserts Arabic and English. `LocaleSeeder` inserts one locale per language, marks Arabic as the default, then writes the translated names. Run locales after languages.

## Routes

```bash
php scribe route:list --path=i18n
php scribe route:list --path=settings/locale
```

Panel routes sit under `/panel/artifact/i18n`. The preference routes are `/settings/locale`. Both use the `web` and `auth` middleware.

`HandleLocale` is not registered by the artifact. Add it on the host middleware stack when session, cookie, and `X-Locale` should set `app()->setLocale()`.

## Tests

From the host application, when an I18n testsuite is configured:

```bash
php scribe test --compact --testsuite=I18n
```
