# Overview: Ugarit I18n Artifact

I18n is the shared locale book of the platform. A language is a code such as `ar` or `en`, with its own native name and a left-to-right flag. A locale is that language, optionally narrowed to a country: `ar`, or `ar-SA`. The locale code is not a column. It is the language code, plus `-{COUNTRY}` when `country_id` is set.

Every language and every locale has a name that lives in a translation row, one row per locale. Soft deletion keeps a language or a locale recoverable. Hard-deleting a language is refused while locales still point at it. Hard-deleting a country clears `locales.country_id`.

Other artifacts do not store locale codes on their translation tables. They store `locale_id`, and this artifact is what turns `ar` into that id. Geography is the country list those locales may point at. The `countries` table itself stays in the geography artifact.
