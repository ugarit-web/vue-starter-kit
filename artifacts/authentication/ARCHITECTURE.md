# Authentication — Architecture

- **Provider:** `Ugarit\Artifacts\Authentication\Providers\AuthenticationServiceProvider`
- **Capabilities:** `authentication.two_factor`, `authentication.passkeys`
- **Integration:** Consumed by `Apps\Auth\Models\User` extending `Ugarit\Artifacts\Users\Models\User` and orchestrated by `Apps\Auth\Providers\AuthAppServiceProvider` via `ugarit/fortify`.
