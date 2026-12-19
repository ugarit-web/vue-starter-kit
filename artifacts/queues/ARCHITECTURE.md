# Queues Artifact — Architecture

- **Provider:** `Ugarit\Artifacts\Queues\Providers\QueuesServiceProvider`
- **Capabilities:** `queues.jobs`, `queues.batches`, `queues.failed_jobs`
- **Integration:** Supplies the relational persistence layer consumed by `Heritage\Queue\DatabaseQueue`, `Heritage\Bus\DatabaseBatchRepository`, and `Heritage\Queue\Failed\DatabaseUuidFailedJobProvider`.
