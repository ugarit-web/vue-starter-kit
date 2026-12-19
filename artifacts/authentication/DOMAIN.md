# Authentication — Domain Specification

- **Artifact Slug:** `authentication`
- **Bounded Context:** Starter-kit security extensions adding Two-Factor Authentication (2FA) and WebAuthn Passkeys on top of `artifacts/users`.
- **Owned Tables / Extensions:** `passkeys` table and 2FA columns (`two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`) on `users`.
- **Dependencies (`$requires`):** `users`.
