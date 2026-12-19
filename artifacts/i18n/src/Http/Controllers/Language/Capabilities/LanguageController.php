<?php

namespace Ugarit\Artifacts\I18n\Http\Controllers\Language\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\I18n\Capabilities\Language\CreateLanguageCapability;
use Ugarit\Artifacts\I18n\Capabilities\Language\DestroyLanguageCapability;
use Ugarit\Artifacts\I18n\Capabilities\Language\EditLanguageCapability;
use Ugarit\Artifacts\I18n\Capabilities\Language\IndexLanguagesCapability;
use Ugarit\Artifacts\I18n\Capabilities\Language\SaveLanguageCapability;
use Ugarit\Artifacts\I18n\Capabilities\Language\ShowLanguageCapability;
use Ugarit\Artifacts\I18n\Http\Requests\Language\Capabilities\DestroyLanguageRequest;
use Ugarit\Artifacts\I18n\Http\Requests\Language\Capabilities\StoreLanguageRequest;
use Ugarit\Artifacts\I18n\Http\Requests\Language\Capabilities\UpdateLanguageRequest;
use Ugarit\Artifacts\I18n\Http\Resources\Language\LanguageResource;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\DestroyLanguageParcel;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\EditLanguageParcel;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\IndexLanguageParcel;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\SaveLanguageParcel;
use Ugarit\Artifacts\I18n\Parcels\Language\Capabilities\ShowLanguageParcel;

/**
 * Handles the HTTP endpoints of the Language capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class LanguageController extends Controller
{
    /**
     * List languages, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexLanguagesCapability::class, IndexLanguageParcel::fromQuery($request->query()), 'i18n::language/Index', LanguageResource::class);
    }

    /**
     * Render the create language form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateLanguageCapability::class, null, 'i18n::language/Create');
    }

    /**
     * Create a language.
     *
     * @param  StoreLanguageRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreLanguageRequest $request)
    {
        return $this->back(SaveLanguageCapability::class, SaveLanguageParcel::fromArray($request->validated()), LanguageResource::class);
    }

    /**
     * Show a language.
     *
     * @param  Language  $language  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Language $language)
    {
        return $this->page(ShowLanguageCapability::class, ShowLanguageParcel::fromModel($language, true), 'i18n::language/Show', LanguageResource::class);
    }

    /**
     * Render the edit form of a language.
     *
     * @param  Language  $language  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Language $language)
    {
        return $this->page(EditLanguageCapability::class, EditLanguageParcel::fromModel($language, true), 'i18n::language/Edit', LanguageResource::class);
    }

    /**
     * Update a language.
     *
     * @param  UpdateLanguageRequest  $request  Validated update payload.
     * @param  Language  $language  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateLanguageRequest $request, Language $language)
    {
        return $this->back(SaveLanguageCapability::class, SaveLanguageParcel::fromArray($request->validated())->setModel($language), LanguageResource::class);
    }

    /**
     * Delete a language, then go to the index (back when it fails).
     *
     * @param  DestroyLanguageRequest  $request  Validated deletion payload.
     * @param  Language  $language  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyLanguageRequest $request, Language $language)
    {
        return $this->toRoute(
            DestroyLanguageCapability::class,
            DestroyLanguageParcel::fromArray([...$request->validated(), 'id' => $language->id])->setModel($language),
            'language.index'
        );
    }
}
