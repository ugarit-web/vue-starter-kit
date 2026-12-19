# Cache Artifact — Database Schema

| Table | Primary Key | Columns |
| :--- | :--- | :--- |
| `cache` | `key` (`string`) | `value` (`mediumText`), `expiration` (`bigInteger`, indexed) |
| `cache_locks` | `key` (`string`) | `owner` (`string`), `expiration` (`bigInteger`, indexed) |
