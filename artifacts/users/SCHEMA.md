# Users — Database Schema

| Table | Primary Key | Key Columns |
| :--- | :--- | :--- |
| `users` | `id` | `name`, `email` (unique), `email_verified_at`, `password`, `remember_token`, timestamps |
| `password_reset_tokens` | `email` | `token`, `created_at` |
| `sessions` | `id` | `user_id` (indexed), `ip_address`, `user_agent`, `payload`, `last_activity` (indexed) |

