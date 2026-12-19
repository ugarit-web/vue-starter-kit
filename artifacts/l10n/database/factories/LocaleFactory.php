<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\I18n\Models\Language;
use Ugarit\Artifacts\L10n\Models\Locale;

/**
 * Unified factory for Locale entities and their multilingual translations.
 *
 * @extends Factory<Locale>
 */
class LocaleFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Locale>
     */
    protected $model = Locale::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'language_id' => Language::factory(),
            'country_id'  => null,
            'default'     => false,
            'active'      => true,
            'name'        => $this->faker->words(2, true),
        ];
    }
}
