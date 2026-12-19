<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Repositories\Language;

use Heritage\Database\Eloquent\Model;
use Heritage\Repositories\TranslationRepository;
use Ugarit\Artifacts\I18n\Contracts\Repositories\Language\LanguageTranslationRepositoryInterface;
use Ugarit\Artifacts\I18n\Models\Language;

/**
 * Persistence of Language translations, addressed by locale code: saving upserts the
 * translation of a language and locale.
 */
class LanguageTranslationRepository extends TranslationRepository implements LanguageTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model|null  $model  Translation model instance; defaults to the Language translation model.
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model ?? (new Language)->newTranslation());
    }
}
