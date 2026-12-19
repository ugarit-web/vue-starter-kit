# Database schema: Ugarit I18n Artifact

Two main tables, each created with `Schema::createTranslatable()`. A column marked `translatable()` is **not** stored on the main table. The schema builder moves it to a paired translation table named `{singular}_translations`.

Migrations live in `database/migrations/`:

| Migration | Tables |
| :--- | :--- |
| `2026_02_19_150334_create_languages_table` | `languages`, `language_translations` |
| `2026_02_20_150334_create_locales_table` | `locales`, `locale_translations` |
| `2026_02_27_237002_add_unique_indexes_to_locales_table` | Partial unique indexes on `locales`, PostgreSQL only |

`string` columns are `varchar(255)` unless a length is given. `id` and every `foreignId` are `bigint unsigned`. `timestamps()` and `softDeletes()` are timestamp columns; `deleted_at` is nullable, and so are `created_at` and `updated_at`.

`locales.code` is not a column. The model appends it from `languages.code` and, when set, `countries.code`.

## Hierarchy

```mermaid
erDiagram
    languages ||--o{ locales : "language_id"
    countries |o--o{ locales : "country_id"

    languages ||--o{ language_translations : "language_id"
    locales ||--o{ locale_translations : "translated_locale_id"
    locales ||--o{ language_translations : "locale_id"
    locales ||--o{ locale_translations : "locale_id"

    languages {
        bigint id PK
        varchar code
        varchar native_name
        boolean ltr
        boolean active
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }
    language_translations {
        bigint id PK
        bigint language_id FK
        bigint locale_id FK
        varchar name
        timestamp created_at
        timestamp updated_at
    }
    locales {
        bigint id PK
        bigint language_id FK
        bigint country_id FK
        boolean default
        boolean active
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }
    locale_translations {
        bigint id PK
        bigint translated_locale_id FK
        bigint locale_id FK
        varchar name
        timestamp created_at
        timestamp updated_at
    }
    countries {
        bigint id PK
        varchar code
    }
```

`countries` is drawn with `id` and `code` only. The rest of that table belongs to geography. Translation tables of other artifacts also store `locale_id` and cascade when a locale row is hard-deleted. Those tables are not part of this artifact.

The parent key on `locale_translations` is `translated_locale_id`, not `locale_id`. `locale_id` is already the locale of the translated name. `Schema::createTranslatable()` renames the parent key when it would otherwise collide with the resolver column.

## Uniqueness

| Index | Columns | Predicate | Drivers |
| :--- | :--- | :--- | :--- |
| `languages_code_unique` | `code` | `deleted_at IS NULL` | PostgreSQL, SQLite, SQL Server |
| `locales_language_id_country_id_unique` | `language_id`, `country_id` | `deleted_at IS NULL AND country_id IS NOT NULL` | PostgreSQL, SQLite, SQL Server |
| `locales_language_id_unique` | `language_id` | `deleted_at IS NULL AND country_id IS NULL` | PostgreSQL, SQLite, SQL Server |
| `locales_default_unique` | `default` | `deleted_at IS NULL AND default IS TRUE` | PostgreSQL, SQLite, SQL Server |
| `language_translations_language_id_locale_id_unique` | `language_id`, `locale_id` | none | All. Translation rows are not soft-deleted |
| `locale_translations_translated_locale_id_locale_id_unique` | `translated_locale_id`, `locale_id` | none | All |

MySQL and MariaDB have no partial indexes. The form requests repeat these rules (`LanguageRules`, `LocaleRules`) so a duplicate live code or locale pair is rejected there too. A soft-deleted language code can be used again.

`code` is `varchar(10)` and `native_name` is `varchar(100)`. HTTP validation uses the same maxima. Translated `name` is `varchar(255)` and the requests allow 2 to 255 characters.

## Delete rules

| From | To | On hard delete |
| :--- | :--- | :--- |
| `languages` | `locales.language_id` | Restrict |
| `countries` | `locales.country_id` | Restrict. Deleting the country must not turn `ar-EG` into `ar` |
| `languages` | `language_translations.language_id` | Cascade |
| `locales` | `locale_translations.translated_locale_id` | Cascade |
| `locales` | `language_translations.locale_id` and `locale_translations.locale_id` | Cascade |

Soft-deleting a language or a locale does not remove translation rows and does not free `languages.code` for reuse.

## `languages`

| Column | Type | Null | Notes |
| :--- | :--- | :--- | :--- |
| `id` | bigint | no | Primary key |
| `code` | varchar(10) | no | Unique among live rows (`deleted_at` is null). A soft-deleted code can be used again. Seeded values are `ar` and `en` |
| `native_name` | varchar(100) | no | Fallback for the translated `name` |
| `font` | varchar(100) | yes | Optional UI font family. Empty when the host theme chooses the font |
| `ltr` | boolean | no | Default true. Arabic is seeded false |
| `active` | boolean | no | Default true |
| `deleted_at` | timestamp | yes | Soft delete |
| `created_at`, `updated_at` | timestamp | yes | |

`name` is only on `language_translations`.

## `language_translations`

| Column | Type | Null | Notes |
| :--- | :--- | :--- | :--- |
| `id` | bigint | no | Primary key |
| `language_id` | bigint | no | Cascade on delete |
| `locale_id` | bigint | no | Cascade on delete. One row per language and locale |
| `name` | varchar(255) | yes | |
| `created_at`, `updated_at` | timestamp | yes | |

The locale column is `locale_id` when `DatabaseLocaleResolver` is bound at migrate time. If the resolver is not bound, `Schema::createTranslatable()` stores a `locale` string of length 10 instead, and there is no foreign key to `locales`.

## `locales`

| Column | Type | Null | Notes |
| :--- | :--- | :--- | :--- |
| `id` | bigint | no | Primary key |
| `language_id` | bigint | no | Restrict on delete |
| `country_id` | bigint | yes | Restrict on delete. Optional region, as in `ar-SA` |
| `default` | boolean | no | Default false. The model clears the flag on other live rows, and `locales_default_unique` rejects a second live default |
| `active` | boolean | no | Default true. Inactive rows stay readable through `fromStorage()` and are rejected by `isAvailable()` |
| `deleted_at` | timestamp | yes | Soft delete |
| `created_at`, `updated_at` | timestamp | yes | |

`name` is only on `locale_translations`. There is no fallback column. A missing name uses the translation written in this locale's own code, then `languages.native_name`, with the country code in parentheses when the locale has one.

## `locale_translations`

| Column | Type | Null | Notes |
| :--- | :--- | :--- | :--- |
| `id` | bigint | no | Primary key |
| `translated_locale_id` | bigint | no | The locale whose name this row translates. Cascade on delete |
| `locale_id` | bigint | no | The locale the name is written in. Cascade on delete |
| `name` | varchar(255) | yes | |
| `created_at`, `updated_at` | timestamp | yes | |

## What is not stored

The manifest describes fallback hierarchies, dictionaries, and RTL layout. The tables store `ltr` and an optional `font` on the language. A locale flag is not a column: the model builds the emoji from `countries.code`, and a locale without a country has none. There is no script column, no plural rules, and no UI translation-key table. `config/i18n.php` lists `supported_locales` for `ar` and `en`; that list is not a table and the resolver does not read it.

Seeded rows, from `LanguageSeeder` and `LocaleSeeder`: languages `ar` (native العربية, RTL) and `en` (native English, LTR), one locale per language with `country_id` null, Arabic as the default, then names in both locales (`العربية` / `Arabic`, `الإنجليزية` / `English`).
