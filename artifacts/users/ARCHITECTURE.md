# Users — Architecture

- **Provider:** `Ugarit\Artifacts\Users\Providers\UsersServiceProvider`
- **Capabilities:** `IndexUsersCapability`, `CreateUserCapability`, `SaveUserCapability`, `ShowUserCapability`, `EditUserCapability`, `DestroyUserCapability`
- **Execution Chain:** `FormRequest -> Parcel -> Capability (#[Authorize]) -> UserRepositoryInterface -> UserOutcome`.

