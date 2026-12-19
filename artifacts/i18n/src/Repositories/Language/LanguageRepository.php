<?php

namespace Ugarit\Artifacts\I18n\Repositories\Language;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\I18n\Contracts\Repositories\Language\LanguageRepositoryInterface;
use Ugarit\Artifacts\I18n\Models\Language;

/**
 * Persistence of Language records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Language>
 */
class LanguageRepository extends ModelRepository implements LanguageRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Language  $model
     */
    public function __construct(Language $model)
    {
        parent::__construct($model);
    }
}
