# Localization (l10n) — Database Schema

| Table | Primary Key | Key Columns |
| :--- | :--- | :--- |
| `locales` | `id` | `code` (unique), `language_id` (FK -> `languages.id`), `country_code`, `direction`, `is_default`, `is_active` |

