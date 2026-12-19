<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Http\Controllers\Locale\Features;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\L10n\Features\Locale\SaveLanguageFileFeature;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\Features\SaveLanguageFileRequest;
use Ugarit\Artifacts\I18n\Http\Resources\Locale\LanguageFile\LanguageFileResource;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Parcels\Locale\Features\SaveLanguageFileParcel;

/**
 * Saves the lines changed in the key-value editor of a language file.
 */
class LanguageFileController extends Controller
{
    public function update(SaveLanguageFileRequest $request, Locale $locale, string $file)
    {
        return $this->back(
            SaveLanguageFileFeature::class,
            (new SaveLanguageFileParcel(key: $file, lines: $request->validated('lines')))->setModel($locale),
            LanguageFileResource::class,
        );
    }
}
