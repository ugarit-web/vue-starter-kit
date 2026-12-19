# Teams — Database Schema

| Table | Primary Key | Key Columns |
| :--- | :--- | :--- |
| `teams` | `id` | `name`, `slug` (unique), `is_personal`, timestamps, softDeletes |
| `team_members` | `id` | `team_id` (FK), `user_id` (FK), `role`, unique(`team_id`, `user_id`) |
| `team_invitations` | `id` | `code` (unique), `team_id` (FK), `email`, `role`, `invited_by` (FK), `expires_at`, `accepted_at` |
| `users` | `ALTER` | `current_team_id` (nullable FK -> `teams.id`) |

