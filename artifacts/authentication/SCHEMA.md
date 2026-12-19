# Authentication — Database Schema

| Table | Change Type | Key Columns |
| :--- | :--- | :--- |
| `users` | `ALTER TABLE` | `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at` |
| `passkeys` | `CREATE TABLE` | `id`, `user_id` (FK -> `users.id`), `name`, `credential_id` (unique), `credential` (`json`), `last_used_at`, timestamps |
