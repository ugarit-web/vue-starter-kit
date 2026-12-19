<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Http\Controllers\Language\Features;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\I18n\Features\Language\SaveLanguageFeature;
use Ugarit\Artifacts\I18n\Http\Requests\Language\Features\StoreLanguageRequest;
use Ugarit\Artifacts\I18n\Http\Requests\Language\Features\UpdateLanguageRequest;
use Ugarit\Artifacts\I18n\Http\Resources\Language\LanguageResource;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\I18n\Parcels\Language\Features\SaveLanguageParcel;

/**
 * Handles the HTTP endpoints of the Language features: saving a language with its translations.
 */
class LanguageController extends Controller
{
    /**
     * Create a language with its translations.
     *
     * @param  StoreLanguageRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreLanguageRequest $request)
    {
        return $this->back(SaveLanguageFeature::class, SaveLanguageParcel::fromArray($request->validated()), LanguageResource::class);
    }

    /**
     * Update a language and its translations.
     *
     * @param  UpdateLanguageRequest  $request  Validated update payload.
     * @param  Language  $language  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateLanguageRequest $request, Language $language)
    {
        return $this->back(SaveLanguageFeature::class, SaveLanguageParcel::fromArray($request->validated())->setModel($language), LanguageResource::class);
    }
}
