<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Http\Controllers\Locale\Features;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\L10n\Features\Locale\SaveLocaleFeature;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\Features\StoreLocaleRequest;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\Features\UpdateLocaleRequest;
use Ugarit\Artifacts\I18n\Http\Resources\Locale\LocaleResource;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Parcels\Locale\Features\SaveLocaleParcel;

/**
 * Handles the HTTP endpoints of the Locale features: saving a locale with its translations.
 */
class LocaleController extends Controller
{
    /**
     * Create a locale with its translations.
     *
     * @param  StoreLocaleRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreLocaleRequest $request)
    {
        return $this->back(SaveLocaleFeature::class, SaveLocaleParcel::fromArray($request->validated()), LocaleResource::class);
    }

    /**
     * Update a locale and its translations.
     *
     * @param  UpdateLocaleRequest  $request  Validated update payload.
     * @param  Locale  $locale  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateLocaleRequest $request, Locale $locale)
    {
        return $this->back(SaveLocaleFeature::class, SaveLocaleParcel::fromArray($request->validated())->setModel($locale), LocaleResource::class);
    }
}
