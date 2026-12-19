# Geography — Domain Specification

- **Artifact Slug:** `geography`
- **Bounded Context:** Territorial administrative hierarchy (ISO-3166 countries, governorates, cities, districts, geospatial locations) with multilingual denominations.
- **Owned Tables:** `countries`, `governorates`, `cities`, `districts`, `locations` (plus translation tables).
- **Dependencies ($requires):** `i18n.translations`, `l10n.locales`.

