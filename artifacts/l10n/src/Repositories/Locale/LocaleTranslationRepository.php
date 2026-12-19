<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Repositories\Locale;

use Heritage\Database\Eloquent\Model;
use Heritage\Repositories\TranslationRepository;
use Ugarit\Artifacts\L10n\Contracts\Repositories\Locale\LocaleTranslationRepositoryInterface;
use Ugarit\Artifacts\L10n\Models\Locale;

/**
 * Persistence of Locale translations, addressed by locale code: saving upserts the
 * translation of a locale and locale.
 */
class LocaleTranslationRepository extends TranslationRepository implements LocaleTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model|null  $model  Translation model instance; defaults to the Locale translation model.
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model ?? (new Locale)->newTranslation());
    }
}
