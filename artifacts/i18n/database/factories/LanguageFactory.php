<?php

namespace Ugarit\Artifacts\I18n\Database\Factories;

use Heritage\Database\Eloquent\Factories\Factory;
use Ugarit\Artifacts\I18n\Models\Language;

/**
 * Unified factory for Language entities and their multilingual translations.
 *
 * @extends Factory<Language>
 */
class LanguageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->languageCode(),
            'native_name' => $this->faker->word(),
            'ltr' => true,
            'active' => true,
            'name' => $this->faker->words(2, true),
        ];
    }
}
