# Changelog

All notable changes to `ugarit-artifacts/i18n` are documented here. Versions follow Ugarit numbering and match the git tags.

## [1.01.00] - 2026-10-17

* feat(languages): add `languages` and `language_translations`, and align `Language`.
* `code` is `varchar(10)`. `native_name` is `varchar(100)` and is the fallback for `name`. `font` is an optional `varchar(100)`. `ltr` defaults to true.
* `name` is created on `language_translations`. The locale column is `locale_id` with no foreign key yet, because `locales` does not exist.
* `languages_code_unique` is partial: `deleted_at IS NULL`. A soft-deleted code can be used again.

## [1.02.00] - 2026-10-17

* feat(locales): add `locales` and `locale_translations`, and align `Locale`.
* `language_id` restricts on delete. `country_id` is nullable and restricts on delete, so removing a country cannot turn `ar-EG` into `ar`.
* The parent key on `locale_translations` is `translated_locale_id`. `locale_id` is the locale the name is written in, and it references `locales`.
* Partial indexes: one live locale per language and country, one live locale per language when the country is null, and one live default (`locales_default_unique`).
* The languages translation foreign key is added now that `locales` exists.
* `code` is an appended accessor. `flag` is derived from the country code. A missing name falls back to the locale's own translation, then to the language `native_name`.

## [1.03.00] - 2026-10-17

* refactor(database)!: delete `2026_01_01_000001_create_i18n_locales_table`, `..._000002_create_i18n_languages_table`, and `..._000003_create_i18n_translations_table`.
* New installs use the translatable tables from 1.01.00 and 1.02.00.

## [1.04.00] - 2026-10-17

* feat(factories): add `LanguageFactory` and `LocaleFactory`.
* `LanguageFactory` uses a unique language code, a native name, `ltr`, and `active`.
* `LocaleFactory` creates the language first, leaves `country_id` null, and does not mark the locale as the default.

## [1.05.00] - 2026-10-17

* feat(seeders): add `LanguageSeeder` and `LocaleSeeder`.
* Languages: `ar` (العربية, RTL) and `en` (English, LTR).
* One locale per language, `country_id` null, Arabic marked default. Names are then written in both locales.

## [1.06.00] - 2026-10-17

* feat(languages): add `LanguageRepository`, `LanguageTranslationRepository`, and their contracts.
* Remove `src/Repositories/LanguageRepository.php`.

## [1.07.00] - 2026-10-17

* feat(languages): add the language capability parcels, the translation save and destroy parcels, the save-feature parcel, and `LanguageOutcome`.

## [1.08.00] - 2026-10-18

* feat(languages): add the language capabilities and their result enums, including translation save and destroy.
* Each capability returns `LanguageOutcome`. `failed()` returns the failed result when `perform()` throws.

## [1.09.00] - 2026-10-18

* feat(languages): add `LanguagePolicy` for the abilities declared with `#[Authorize]` on the language capabilities.

## [1.10.00] - 2026-10-18

* feat(locales): add `LocaleRepository`, `LocaleTranslationRepository`, and their contracts.
* Remove `src/Repositories/LocaleRepository.php`.

## [1.11.00] - 2026-10-18

* feat(locales): add the locale capability parcels, the translation parcels (addressed by `translated_locale_id`), the save-feature parcel, and `LocaleOutcome`.

## [1.12.00] - 2026-10-18

* feat(locales): add the locale capabilities and their result enums, including translation save and destroy.

## [1.13.00] - 2026-10-18

* feat(locales): add `LocalePolicy`.

## [1.14.00] - 2026-10-18

* feat(resolver): add `DatabaseLocaleResolver`.
* `storageColumn()` is `locale_id`. Codes are `languages.code`, or that code plus `-{country}` when `country_id` is set.
* `available()` and `isAvailable()` return active locales. `fromStorage()` still reads inactive ones. Soft-deleted rows are excluded.
* The map is cached for 24 hours under `i18n.resolver.locales` and kept on the resolver instance. `flush()` forgets both.
* Locales are read with a query builder, not through the translatable `Locale` model.

## [1.15.00] - 2026-10-18

* feat(rules): add `LocaleCodeExists`.
* The rule splits `ar-SA` into a language code and a country code and requires a matching live locale.

## [1.16.00] - 2026-10-19

* feat(languages): add the language capability, feature, and translation controllers, the form requests, and the resources.
* `LanguageRules` limits `code` to 10 and `native_name` to 100, and requires the code to be unique among languages whose `deleted_at` is null. `font` is optional and at most 100 characters. Translated `name` is 2 to 255 characters.
* These rules also protect MySQL and MariaDB, which cannot store the partial unique index.
* Remove the 1.00.00 `LanguageController`.

## [1.17.00] - 2026-10-19

* feat(locales): add the locale capability, feature, and translation controllers, the form requests, and the resources.
* `LocaleRules` requires a live language. `country_id` must be a live country when it is sent.
* `language_id` is unique among live locales that share the country, and among live locales with `country_id` null when the country is omitted. Update ignores the current locale.
* Remove the 1.00.00 `LocaleController`.

## [1.18.00] - 2026-10-19

* feat(settings): add `EditLocaleSettingCapability`, `SetLocaleCapability`, their parcels, results, controller, and `SetLocaleRequest`.
* The edit capability returns the active locales. Set refuses a code the resolver does not mark active.
* Set writes `session('locale')` and a forever cookie named `locale`, then dispatches `LocaleChangedSignal` with the new code and the previous application locale.

## [1.19.00] - 2026-10-19

* feat(languages): add `SaveLanguageFeature`.
* The flow saves the language, then for each locale in `translations` calls save or, when the locale is null, destroy. Omitted locales stay as they are.
* A failed step rolls the transaction back. An empty translation payload returns `SUCCESS_NO_TRANSLATION`.

## [1.20.00] - 2026-10-19

* feat(locales): add `SaveLocaleFeature`.
* One transaction saves the locale, upserts or deletes each locale in the payload, and reloads the locale with its translations.
* Saving `default` true still clears the flag on the other live locales. `locales_default_unique` rejects a second live default if two saves race.

## [1.21.00] - 2026-10-19

* feat(http): add `LocaleHelper` for code and `locale_id` conversion, the current locale, and a localized date.
* feat(http): add `HandleLocale`. It is not attached by `routes/web.php`.
* The middleware accepts `xx` or `xx-xx` and then keeps only the part before `-` or `_`, so `ar-SA` becomes `ar`.

## [1.22.00] - 2026-10-19

* feat(provider): `I18nServiceProvider` binds `DatabaseLocaleResolver` to `LocaleResolver`.
* On boot, when the tables exist, the active default locale's code is written to `config('locale.default_locale')`. CLI and queue processes see the panel value.
* Saving, deleting, or restoring a language or a locale calls `DatabaseLocaleResolver::flush()`.
* `config/i18n.php` names the locale and language models. The resolver reads `i18n.models.locale`.

## [1.23.00] - 2026-10-19

* feat(i18n): add `lang/en` and `lang/ar` lines for `language`, `locale`, and `artifact`.

## [1.24.00] - 2026-10-19

* feat(panel): add `routes/web.php`. Middleware is `web` and `auth`.
* GET and POST `/settings/locale` edit and set the active locale.
* Under `panel/artifact/i18n`: the artifact summary, language and locale capability resources, feature resources limited to store and update, and nested translation resources limited to store, update, and destroy.
* Add `ShowArtifactCapability`, `ShowArtifactResult`, and `ArtifactController`.

## [2.00.00] - 2026-10-19

* refactor(i18n)!: remove the 1.00.00 application layer now that capabilities and features cover it.
* Delete the DTOs, the use cases, `I18nOutcome`, `I18nResponder`, `Translation`, and the old repository contracts.
* Delete `HasTranslatableAttributes`. Translation behavior lives on the kernel model. `HasLocale` remains.
* Delete `tests/Unit/LocaleDTOTest.php`. Add the Pest bootstrap files.
* `composer.json` requires PHP `^8.3` and `ugarit/framework` `^1.00.00`, and autoloads the factories and seeders.

## [2.00.01] - 2026-10-19

* feat(schema): add `2026_10_19_160000_refine_i18n_constraints`.
* Drops a plain unique index that still covers soft-deleted rows, then creates the partial indexes from 1.01.00 and 1.02.00 when the driver supports them.
* Adds `languages.font` when the column is missing.
* Replaces `locales.country_id` `ON DELETE SET NULL` with `RESTRICT`.
* Adds the `language_translations.locale_id` foreign key when that column exists and the key does not.
* `down()` does not restore the old indexes.

## [2.00.02] - 2026-10-19

* docs(i18n): rewrite `OVERVIEW.md`. A language is a code. A locale is that language plus an optional country. Other artifacts store `locale_id`.
* docs(i18n): rewrite `ARCHITECTURE.md`. The manifest version is 2.00.04. The page records the resolver order, the cache key, `HandleLocale`, and which `config/i18n.php` keys the running code does not read.

## [2.00.03] - 2026-10-19

* docs(i18n): add `SCHEMA.md`.
* The hierarchy diagram lists every column. `locales.code` is not a column. `locale_translations` uses `translated_locale_id`.
* The uniqueness table lists the partial indexes, including `deleted_at IS NULL` on `languages.code`, and states that a soft-deleted code can be used again.
* Delete rules: restrict from language to locale, restrict from country to locale, cascade from a parent to its translation rows and from `locales` to `locale_id`.

## [2.00.04] - 2026-10-19

* docs(i18n): rewrite `README.md` with the capability table, the panel and settings routes, and links to the schema and this changelog. The install constraint is `^2.00.00`.
* docs(i18n): rewrite `INSTALLATION.md` for PHP 8.3, `ugarit/framework` `^1.00.00`, and the requirement that `countries` exists before the locales migration.
* docs(i18n): rewrite `CONTRIBUTING.md`, `ROADMAP.md`, `SECURITY.md`, `CONTACT.md`, and `CODE_OF_CONDUCT.md` for the artifact.
* Phase 1 of the roadmap is the 2.00.00 registry. The manifest version is 2.00.04.

## [2.00.05] - 2026-10-19

* feat(locales): add the `code` label to the locale language lines (`Code` / `الرمز`).
* The locale listing and the locale summary use it for the locale code (`ar`, `en`, `ar-PS`).
* The language and country columns show the related record's name. A missing name falls back to `native_name`.

## [1.00.00] - 2026-09-18

* feat(i18n): initialize the official i18n artifact.
