<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\BelongsTo;
use Heritage\Database\Eloquent\SoftDeletes;
use Ugarit\Artifacts\Geography\Models\Country;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\L10n\Database\Factories\LocaleFactory;

/**
 * Eloquent model representing a Locale entity: a language, optionally associated with
 * a country ("ar", "ar-SA"), with translatable attributes and soft deletion.
 */
class Locale extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Create a new factory instance for the model.
     *
     * @return LocaleFactory
     */
    protected static function newFactory(): LocaleFactory
    {
        return LocaleFactory::new();
    }

    /**
     * The accessors appended to the model's array form.
     *
     * @var list<string>
     */
    protected $appends = [
        'code',
        'flag',
    ];

    /**
     * The relations always loaded, which the code is made of.
     *
     * @var list<string>
     */
    protected $with = [
        'language',
        'country',
    ];

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'language_id',
        'country_id',
        'default',
        'active',
    ];

    /**
     * Translatable attribute keys handled by the translation layer.
     *
     * @var list<string>
     */
    protected array $translatable = [
        'name',
    ];

    /**
     * Attribute casting definitions.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'language_id' => 'integer',
        'country_id'  => 'integer',
        'default'      => 'boolean',
        'active'       => 'boolean',
    ];

    /**
     * Fallback mapping for translatable fields.
     *
     * @var array<string, string>
     */
    protected array $translatableFallback = [];

    /**
     * The language the locale belongs to.
     *
     * @return BelongsTo<Language, $this>
     */
    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    /**
     * The country the locale belongs to.
     *
     * @return BelongsTo<Country, $this>
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * The locale code: the language code, followed by the country code if any ("ar", "ar-SA").
     *
     * @return string|null
     */
    public function getCodeAttribute(): ?string
    {
        $language = $this->language?->code;
        $country = $this->country?->code;

        if (! $language) {
            return null;
        }

        return $country ? "{$language}-{$country}" : $language;
    }

    /**
     * Emoji flag from the related country code. A locale without a country has no flag.
     *
     * @return string|null
     */
    public function getFlagAttribute(): ?string
    {
        $code = $this->country?->code;

        if (! is_string($code) || strlen($code) !== 2) {
            return null;
        }

        $code = strtoupper($code);
        $flag = '';

        foreach (str_split($code) as $char) {
            if ($char < 'A' || $char > 'Z') {
                return null;
            }

            $flag .= mb_chr(0x1F1E6 + ord($char) - ord('A'));
        }

        return $flag;
    }

    /**
     * Current translation, then this locale's own name, then the language native name.
     *
     * @param  string  $key
     * @return mixed
     */
    public function getTranslatableFallbackValue(string $key): mixed
    {
        if ($key === 'name') {
            $own = $this->code ? $this->getTranslatedAttribute('name', $this->code) : null;

            if ($own !== null) {
                return $own;
            }

            $native = $this->language?->native_name;

            if (is_string($native) && $native !== '') {
                $country = $this->country?->code;

                return is_string($country) && $country !== '' ? "{$native} ({$country})" : $native;
            }
        }

        return parent::getTranslatableFallbackValue($key);
    }

    /**
     * Keep a single default locale: saving one as default clears the flag of the others.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::saving(function (self $locale) {
            if ($locale->default) {
                static::query()->whereKeyNot($locale->getKey() ?? 0)->update(['default' => false]);
            }
        });
    }
}
