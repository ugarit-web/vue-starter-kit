<?php

namespace Ugarit\Artifacts\L10n\Http\Controllers\Locale\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Throwable;
use Ugarit\Artifacts\L10n\Capabilities\Locale\CreateLocaleCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\DestroyLocaleCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\EditLocaleCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\LanguageFile\IndexLanguageFilesCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\IndexLocalesCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\SaveLocaleCapability;
use Ugarit\Artifacts\L10n\Capabilities\Locale\ShowLocaleCapability;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities\DestroyLocaleRequest;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities\StoreLocaleRequest;
use Ugarit\Artifacts\L10n\Http\Requests\Locale\Capabilities\UpdateLocaleRequest;
use Ugarit\Artifacts\I18n\Http\Resources\Locale\LanguageFile\LanguageFileResource;
use Ugarit\Artifacts\I18n\Http\Resources\Locale\LocaleResource;
use Ugarit\Artifacts\L10n\Models\Locale;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\DestroyLocaleParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\EditLocaleParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\LanguageFile\IndexLanguageFilesParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\IndexLocaleParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\SaveLocaleParcel;
use Ugarit\Artifacts\L10n\Parcels\Locale\Capabilities\ShowLocaleParcel;

/**
 * Handles the HTTP endpoints of the Locale capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class LocaleController extends Controller
{
    /**
     * List locales, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexLocalesCapability::class, IndexLocaleParcel::fromQuery($request->query()), 'l10n::locale/Index', LocaleResource::class);
    }

    /**
     * Render the create locale form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateLocaleCapability::class, null, 'l10n::locale/Create');
    }

    /**
     * Create a locale.
     *
     * @param  StoreLocaleRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreLocaleRequest $request)
    {
        return $this->back(SaveLocaleCapability::class, SaveLocaleParcel::fromArray($request->validated()), LocaleResource::class);
    }

    /**
     * Show a locale.
     *
     * @param  Locale  $locale  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Locale $locale)
    {
        $files = [];

        try {
            $listed = $this->run(
                IndexLanguageFilesCapability::class,
                (new IndexLanguageFilesParcel())->setModel($locale),
            );

            if ($listed->isSuccess()) {
                $files = LanguageFileResource::collection($listed->data())->resolve();
            }
        } catch (Throwable) {
            $files = [];
        }

        return $this->page(
            ShowLocaleCapability::class,
            ShowLocaleParcel::fromModel($locale, true),
            'l10n::locale/Show',
            LocaleResource::class,
            ['files' => $files],
        );
    }

    /**
     * Render the edit form of a locale.
     *
     * @param  Locale  $locale  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Locale $locale)
    {
        return $this->page(EditLocaleCapability::class, EditLocaleParcel::fromModel($locale, true), 'l10n::locale/Edit', LocaleResource::class);
    }

    /**
     * Update a locale.
     *
     * @param  UpdateLocaleRequest  $request  Validated update payload.
     * @param  Locale  $locale  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateLocaleRequest $request, Locale $locale)
    {
        return $this->back(SaveLocaleCapability::class, SaveLocaleParcel::fromArray($request->validated())->setModel($locale), LocaleResource::class);
    }

    /**
     * Delete a locale, then go to the index (back when it fails).
     *
     * @param  DestroyLocaleRequest  $request  Validated deletion payload.
     * @param  Locale  $locale  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyLocaleRequest $request, Locale $locale)
    {
        return $this->toRoute(
            DestroyLocaleCapability::class,
            DestroyLocaleParcel::fromArray([...$request->validated(), 'id' => $locale->id])->setModel($locale),
            'locale.index'
        );
    }
}
