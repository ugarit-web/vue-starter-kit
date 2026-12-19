# Queues Artifact — Database Schema

| Table | Primary Key | Key Columns & Indexes |
| :--- | :--- | :--- |
| `jobs` | `id` (`bigint`) | `queue` (indexed), `payload`, `attempts`, `reserved_at`, `available_at`, `created_at` |
| `job_batches` | `id` (`string`) | `name`, `total_jobs`, `pending_jobs`, `failed_jobs`, `failed_job_ids`, `options`, `cancelled_at`, `created_at`, `finished_at` |
| `failed_jobs` | `id` (`bigint`) | `uuid` (unique), `connection`, `queue`, `payload`, `exception`, `failed_at`, composite index `(connection, queue, failed_at)` |
