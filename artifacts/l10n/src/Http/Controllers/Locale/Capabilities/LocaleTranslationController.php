<?php

namespace Ugarit\Artifacts\L10n\Http\Controllers\Locale\Capabilities;

use Heritage\Database\Eloquent\RuntimeTranslation;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\L10n\Capabilities\Locale\Translation\DestroyLocaleTranslationCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\Translation\SaveLocaleTranslationCapability;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities\Translation\DestroyLocaleTranslationRequest;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities\Translation\StoreLocaleTranslationRequest;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities\Translation\UpdateLocaleTranslationRequest;
use Ugarit\Artifacts\I18n\Http\Resources\Locale\Translation\LocaleTranslationResource;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\Translation\DestroyLocaleTranslationParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\Translation\SaveLocaleTranslationParcel;

/**
 * Handles the HTTP endpoints of the Locale translations, nested under their locale.
 */
class LocaleTranslationController extends Controller
{
    /**
     * Create the translation of a locale for one locale.
     *
     * @param  StoreLocaleTranslationRequest  $request  Validated creation payload.
     * @param  Locale  $locale  Resolved via route-model binding.
     * @return mixed
     */
    public function store(StoreLocaleTranslationRequest $request, Locale $locale)
    {
        return $this->back(
            SaveLocaleTranslationCapability::class,
            SaveLocaleTranslationParcel::fromArray([...$request->validated(), 'translated_locale_id' => $locale->id]),
            LocaleTranslationResource::class,
        );
    }

    /**
     * Update a translation of a locale.
     *
     * @param  UpdateLocaleTranslationRequest  $request  Validated update payload.
     * @param  Locale  $locale  Resolved via route-model binding.
     * @param  RuntimeTranslation  $localeTranslation  Resolved through the locale (404 for another locale's).
     * @return mixed
     */
    public function update(UpdateLocaleTranslationRequest $request, Locale $locale, RuntimeTranslation $localeTranslation)
    {
        return $this->back(
            SaveLocaleTranslationCapability::class,
            SaveLocaleTranslationParcel::fromArray($request->validated())->setModel($localeTranslation),
            LocaleTranslationResource::class,
        );
    }

    /**
     * Delete a translation of a locale.
     *
     * @param  DestroyLocaleTranslationRequest  $request  Validated deletion payload.
     * @param  Locale  $locale  Resolved via route-model binding.
     * @param  RuntimeTranslation  $localeTranslation  Resolved through the locale (404 for another locale's).
     * @return mixed
     */
    public function destroy(DestroyLocaleTranslationRequest $request, Locale $locale, RuntimeTranslation $localeTranslation)
    {
        return $this->back(
            DestroyLocaleTranslationCapability::class,
            DestroyLocaleTranslationParcel::fromArray(['translated_locale_id' => $locale->id])->setModel($localeTranslation),
        );
    }
}
