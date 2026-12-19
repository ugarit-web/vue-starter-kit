# Queues Artifact — Domain Specification

- **Artifact Slug:** `queues`
- **Bounded Context:** Asynchronous background job execution, batch lifecycle tracking, and failed job dead-letter persistence.
- **Owned Tables:** `jobs`, `job_batches`, `failed_jobs`.
- **Dependencies (`$requires`):** None.
