<?php

namespace Ugarit\Artifacts\L10n\Repositories\Locale;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\L10n\Contracts\Repositories\Locale\LocaleRepositoryInterface;
use Ugarit\Artifacts\L10n\Models\Locale;

/**
 * Persistence of Locale records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Locale>
 */
class LocaleRepository extends ModelRepository implements LocaleRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Locale  $model
     */
    public function __construct(Locale $model)
    {
        parent::__construct($model);
    }
}
