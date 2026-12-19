<?php

namespace Ugarit\Artifacts\I18n\Http\Resources\Locale;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;
use Ugarit\Artifacts\Geography\Http\Resources\Country\CountryResource;
use Ugarit\Artifacts\I18n\Http\Resources\Language\LanguageResource;

/**
 * JSON resource representing a Locale, with its code, translated name, language and country (the
 * shared "locale" and "locales" page props are made of it).
 */
class LocaleResource extends JsonResource
{
    /**
     * Disable the default "data" wrapper for this resource.
     *
     * @var string|null
     */
    public static $wrap = null;

    /**
     * Transform the resource into its API array representation.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'language_id' => $this->language_id,
            'country_id' => $this->country_id,
            'code' => $this->code,
            'language' => $this->whenLoaded('language', fn () => LanguageResource::make($this->language)->resolve()),
            'country' => $this->whenLoaded('country', fn () => $this->country ? CountryResource::make($this->country)->resolve() : null),
            'default' => $this->default,
            'active' => $this->active,
            'name' => $this->name,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'translations' => $this->whenLoaded('translations', fn () => (object) $this->translationsToArray()),
        ];
    }
}
