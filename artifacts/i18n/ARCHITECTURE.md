# Architecture: Ugarit I18n Artifact

I18n follows Artifact-Driven Architecture. A **capability** does one operation on one record. A **feature** composes capabilities. HTTP controllers only validate input, build a parcel, and return the outcome.

## Pipeline

```mermaid
graph TD
    Client[Panel / HTTP client] --> Ctrl[Controller]
    Ctrl --> Parcel[Parcel]
    Parcel --> Feature[Save feature]
    Parcel --> Capability[Capability]
    Feature --> Capability
    Capability --> Repo[Repository]
    Repo --> Model[Eloquent model]
    Capability --> Outcome[Outcome]
    Feature --> Outcome
    Outcome --> Ctrl
    Ctrl --> Client
```

Saving a language or a locale with its translations is a feature:

1. `Save{Entity}Capability` writes the main-table columns.
2. For each locale in the payload, `Save{Entity}TranslationCapability` upserts that locale. A locale sent as `null` is deleted. Omitted locales are left as they are.
3. `Show{Entity}Capability` reloads the record with its translations.

The three steps run in one transaction. A failed step rolls the save back and returns that step's result. An empty translation payload returns `SUCCESS_NO_TRANSLATION`.

Reading, creating a form, editing, and destroying go straight to a capability. They do not pass through the save feature.

Switching the active locale is also a capability, not a feature. `SetLocaleCapability` writes the code into the session and a forever cookie named `locale`, then dispatches `LocaleChangedSignal` with the new code and the previous application locale. It refuses a code the resolver does not mark active.

## Where code lives

| Layer | Directory | Responsibility |
| :--- | :--- | :--- |
| **Manifest** | `art.php` | Id `i18n`, version `2.00.05`, capability slugs `locales`, `languages`, `translations` |
| **Capabilities** | `src/Capabilities/{Entity}/` | Index, create, show, edit, save, destroy, and translation save/destroy |
| **Settings** | `src/Capabilities/Settings/` | Edit the preference form, and set the active locale |
| **Features** | `src/Features/{Entity}/` | `SaveLanguageFeature` and `SaveLocaleFeature` |
| **Parcels** | `src/Parcels/` | Typed input for a capability or a feature |
| **Outcomes** | `src/Outcomes/{Entity}/` | Result envelope for that entity |
| **Enums** | `src/Enums/` | Result codes (`SUCCESS`, `FAILED`, and the save-feature variants) |
| **Repositories** | `src/Repositories/` | Eloquent access behind a contract in `src/Contracts/Repositories/` |
| **Policies** | `src/Policies/` | Authorization used by `#[Authorize]`. Every ability currently returns true |
| **Resolver** | `src/Localization/DatabaseLocaleResolver.php` | Bound to `Heritage\Contracts\Translation\LocaleResolver` |
| **HTTP** | `src/Http/` | Controllers, form requests, JSON resources, `HandleLocale` |
| **Rules** | `src/Rules/LocaleCodeExists.php` | The settings form accepts a code that matches a stored locale |
| **Helpers** | `src/Helpers/LocaleHelper.php` | Code and `locale_id` conversion, current locale, date formatting |
| **Models** | `src/Models/` | `Language`, `Locale` |
| **Schema** | `database/migrations/` | `Schema::createTranslatable()` per entity. See [SCHEMA.md](SCHEMA.md) |
| **Routes** | `routes/web.php` | Loaded by the kernel from the artifact |
| **Language** | `lang/` | `i18n::` strings in `en` and `ar` |
| **Config** | `config/i18n.php` | Model class for the resolver. See below |

`I18nServiceProvider` is registered from the manifest. The kernel loads config, migrations, translations, views, and `routes/web.php` by convention. The provider's only binding is the locale resolver.

## Locale resolver

`Heritage\Translation\Locales::resolver()` picks a resolver in this order:

1. The class named in `config('locale.resolver')`, when that value is a non-empty string.
2. The binding on `LocaleResolver`. This artifact binds `DatabaseLocaleResolver`.
3. The kernel `ConfigLocaleResolver`, which does not use the database.

`DatabaseLocaleResolver` reads `locales` with a query builder join to `languages` and a left join to `countries`. It does not load the `Locale` or `Language` models, because those models are themselves translatable and would ask the resolver for their own names.

| Method | Behavior |
| :--- | :--- |
| `storageColumn()` | `locale_id` |
| `storageTable()` | The table of `config('i18n.models.locale')` |
| `toStorage($code)` | The locale id, or null |
| `fromStorage($id)` | The code, including inactive locales |
| `available()` / `isAvailable()` | Active locales only. Soft-deleted rows are excluded |
| `default()` | The active locale flagged `default`, else `config('locale.default_locale')`, else `config('app.locale')`, else `en` |
| `fallback()` | `config('locale.fallback_locale')`, else `config('app.fallback_locale')`, else `en` |
| `label($code)` | The language `native_name` |
| `current()` | `app()->getLocale()` |

A missing code is loaded once more, so a locale created during the request is visible. The map is kept on the resolver instance and in the cache key `i18n.resolver.locales` for 24 hours. Saving, deleting, or restoring a language or a locale forgets that key.

The code of a row is `languages.code`, or `languages.code + '-' + countries.code` when `country_id` is set. Two rows that produce the same code collapse to one map entry; the later row wins.

## Active locale on a request

`HandleLocale` is a middleware class. `routes/web.php` does not attach it, and the provider does not register it. A host that adds it resolves the locale in this order: session `locale`, cookie `locale`, header `X-Locale`, then `config('locale.default_locale')`, `config('locale.locale')`, or `config('app.locale')`.

The middleware keeps codes that match `xx` or `xx-xx` / `xx_xx` and are at most 12 characters. It then keeps only the part before `-` or `_`, so `ar-SA` and `ar_SA` become `ar`. It does not ask the resolver whether that code is an active locale.

`SetLocaleCapability` stores the code it was given, including a regional code such as `ar-SA`. A later request that runs `HandleLocale` reduces that value to the language code.

## Configuration the running code reads

| Key | Reader |
| :--- | :--- |
| `locale.storage` | `id` makes `Schema::createTranslatable()` store `locale_id` even when the i18n provider has not booted. `code` stores a locale string. Empty follows the bound resolver |
| `i18n.models.locale` | `DatabaseLocaleResolver`, `LocaleHelper` |
| `locale.resolver` | `Locales::resolver()`, ahead of the artifact binding |
| `locale.default_locale`, `locale.locale`, `app.locale` | Resolver default and `HandleLocale` |
| `locale.fallback_locale`, `app.fallback_locale` | Resolver fallback |

`config/i18n.php` also declares `tables`, `supported_locales`, `features` (cascade, browser detection, missing-key persistence), `cache`, and `routes` (an `api/v1/i18n` prefix and an `i18n` web prefix). The routes file, the resolver, and the provider do not read those keys. The live routes are the table in [README.md](README.md).

## Invariants

1. Controllers do not query or mutate models. Repositories do.
2. A feature does not write columns itself. It calls capabilities.
3. Translated `name` values are not columns on `languages` or `locales`. They are rows in `language_translations` and `locale_translations`.
4. `Language` falls back from a missing `name` to `native_name`. `Locale` has an empty fallback map.
5. `Locale::$with` always loads `language` and `country`, because `code` is an appended accessor built from those relations.
6. Saving a locale with `default` true clears `default` on the other non-deleted locales. `locales_default_unique` is the database backstop when two saves race.
7. Policies currently allow every ability. `#[Authorize]` still runs them.
8. `LanguageCreatedSignal` is declared. No capability dispatches it.
