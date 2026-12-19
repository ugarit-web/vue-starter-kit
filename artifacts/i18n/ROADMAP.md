# Roadmap: Ugarit I18n Artifact

### Phase 1: Locale registry (v2.00.00) — in the tree

* Languages and locales, each with a translation table, as documented in [SCHEMA.md](SCHEMA.md).
* Capabilities for index, create, show, edit, save, destroy, and per-locale translation save/destroy.
* One save feature per entity: the record and its translations commit in a single transaction.
* `DatabaseLocaleResolver` bound to the kernel `LocaleResolver` contract.
* Preference routes that store the chosen code in the session and a cookie.
* Seeded Arabic and English languages, and a default Arabic locale.

### Phase 2: Constraints that match every driver

* PostgreSQL, SQLite, and SQL Server store the partial unique indexes, including one live default locale. MySQL and MariaDB still rely on `LanguageRules` and `LocaleRules`.
* HTTP rules match `varchar(10)`, `varchar(100)`, and the translated `name` length of 255.

### Later, only if the manifest grows into behavior

`config/i18n.php` describes cascade fallback, browser detection, a translation cache, and an `api/v1/i18n` prefix. The resolver and `routes/web.php` do not implement those switches. Arabic pluralization and machine translation are not in this artifact.
