# Cache Artifact — Architecture

- **Provider:** `Ugarit\Artifacts\Cache\Providers\CacheServiceProvider`
- **Capabilities:** `cache.store`, `cache.locks`
- **Integration:** Supplies the relational persistence layer consumed by `Heritage\Cache\DatabaseStore` and `Heritage\Cache\DatabaseLock` when `CACHE_STORE=database`.
