<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\I18n\Models;

use Heritage\Database\Eloquent\Factories\HasFactory;
use Heritage\Database\Eloquent\Model;
use Heritage\Database\Eloquent\Relations\HasMany;
use Heritage\Database\Eloquent\SoftDeletes;

/**
 * Eloquent model representing a Language entity, with translatable attributes (stored in its
 * translation table) and soft deletion.
 */
class Language extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'native_name',
        'font',
        'ltr',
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
        'ltr' => 'boolean',
        'active' => 'boolean',
    ];

    /**
     * Fallback mapping for translatable fields.
     *
     * @var array<string, string>
     */
    protected array $translatableFallback = [
        'name' => 'native_name',
    ];

    /**
     * The locales of the language.
     *
     * @return HasMany<\Ugarit\Artifacts\L10n\Models\Locale, $this>
     */
    public function locales(): HasMany
    {
        return $this->hasMany(\Ugarit\Artifacts\L10n\Models\Locale::class);
    }
}
