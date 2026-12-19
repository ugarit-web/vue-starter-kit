<?php

namespace Ugarit\Artifacts\I18n\Http\Controllers\Language\Capabilities;

use Heritage\Database\Eloquent\RuntimeTranslation;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\I18n\Capabilities\Language\Translation\DestroyLanguageTranslationCapability;
use Ugarit\Artifacts\I18n\Capabilities\Language\Translation\SaveLanguageTranslationCapability;
use Ugarit\Artifacts\I18n\Http\Requests\Language\Capabilities\Translation\DestroyLanguageTranslationRequest;
use Ugarit\Artifacts\I18n\Http\Requests\Language\Capabilities\Translation\StoreLanguageTranslationRequest;
use Ugarit\Artifacts\I18n\Http\Requests\Language\Capabilities\Translation\UpdateLanguageTranslationRequest;
use Ugarit\Artifacts\I18n\Http\Resources\Language\Translation\LanguageTranslationResource;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\Translation\DestroyLanguageTranslationParcel;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\Translation\SaveLanguageTranslationParcel;

/**
 * Handles the HTTP endpoints of the Language translations, nested under their language.
 */
class LanguageTranslationController extends Controller
{
    /**
     * Create the translation of a language for one locale.
     *
     * @param  StoreLanguageTranslationRequest  $request  Validated creation payload.
     * @param  Language  $language  Resolved via route-model binding.
     * @return mixed
     */
    public function store(StoreLanguageTranslationRequest $request, Language $language)
    {
        return $this->back(
            SaveLanguageTranslationCapability::class,
            SaveLanguageTranslationParcel::fromArray([...$request->validated(), 'language_id' => $language->id]),
            LanguageTranslationResource::class,
        );
    }

    /**
     * Update a translation of a language.
     *
     * @param  UpdateLanguageTranslationRequest  $request  Validated update payload.
     * @param  Language  $language  Resolved via route-model binding.
     * @param  RuntimeTranslation  $languageTranslation  Resolved through the language (404 for another language's).
     * @return mixed
     */
    public function update(UpdateLanguageTranslationRequest $request, Language $language, RuntimeTranslation $languageTranslation)
    {
        return $this->back(
            SaveLanguageTranslationCapability::class,
            SaveLanguageTranslationParcel::fromArray($request->validated())->setModel($languageTranslation),
            LanguageTranslationResource::class,
        );
    }

    /**
     * Delete a translation of a language.
     *
     * @param  DestroyLanguageTranslationRequest  $request  Validated deletion payload.
     * @param  Language  $language  Resolved via route-model binding.
     * @param  RuntimeTranslation  $languageTranslation  Resolved through the language (404 for another language's).
     * @return mixed
     */
    public function destroy(DestroyLanguageTranslationRequest $request, Language $language, RuntimeTranslation $languageTranslation)
    {
        return $this->back(
            DestroyLanguageTranslationCapability::class,
            DestroyLanguageTranslationParcel::fromArray(['language_id' => $language->id])->setModel($languageTranslation),
        );
    }
}
