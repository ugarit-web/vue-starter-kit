# Localization (l10n) — Architecture

- **Provider:** `Ugarit\Artifacts\L10n\Providers\L10nServiceProvider`
- **Capabilities:** `l10n.locales`, `l10n.language_files`, `l10n.resolver`
- **Execution Chain:** `FormRequest -> Parcel -> Feature/Capability -> LocaleRepositoryInterface -> Outcome`.

