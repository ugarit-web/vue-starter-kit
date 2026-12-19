<?php

namespace Ugarit\Artifacts\L10n\Http\Controllers\Settings;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\L10n\Capabilities\Settings\EditLocaleSettingCapability;
use Ugarit\Artifacts\L10n\Capabilities\Settings\SetLocaleCapability;
use Ugarit\Artifacts\L10n\Http\Requests\Settings\Capabilities\SetLocaleRequest;
use Ugarit\Artifacts\I18n\Http\Resources\Locale\LocaleResource;
use Ugarit\Artifacts\L10n\Parcels\Settings\Capabilities\SetLocaleParcel;

class LocaleController extends Controller
{
    /**
     * Run EditLocaleSettingCapability and render its page.
     *
     * @return mixed
     */
    public function edit()
    {
        return $this->page(EditLocaleSettingCapability::class, null, 'l10n::settings/Locale', LocaleResource::class);
    }

    /**
     * Run SetLocaleCapability and redirect back with its feedback.
     *
     * @param  SetLocaleRequest  $request
     * @return mixed
     */
    public function set(SetLocaleRequest $request)
    {
        return $this->back(SetLocaleCapability::class, SetLocaleParcel::fromArray($request->validated()));
    }
}
