<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::createTranslatable('locales', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // Reference to the related language
            $table->foreignId('language_id')->constrained();

            // Reference to the related country (optional). Restrict: clearing it would
            // collapse ar-EG into ar and collide with the country-less locale.
            $table->foreignId('country_id')->nullable()->constrained();

            // Name (text, translated)
            $table->string('name')->translatable();

            // Default (true/false flag)
            $table->boolean('default')->default(false);

            // Active (true/false flag)
            $table->boolean('active')->default(true);

            // Soft deletion timestamp for auditing and data safety
            $table->softDeletes();

            // Record creation and update timestamps
            $table->timestamps();
        }, [
            'locale_column' => 'locale_id',
            'locale_table' => 'locales',
        ]);

        if (Schema::getConnection()->getSchemaBuilder()->supportsPartialIndexes()) {
            Schema::partialUnique('locales', ['language_id', 'country_id'], ['country_id' => 'not null']);
            Schema::partialUnique('locales', ['language_id'], ['country_id' => 'null']);
            Schema::partialUnique('locales', ['default'], ['default' => 'true']);
        }

        if (Schema::hasTable('language_translations') && ! Schema::hasForeignKey('language_translations', ['locale_id'])) {
            Schema::table('language_translations', function (Blueprint $table) {
                $table->foreign('locale_id')->references('id')->on('locales')->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExistsTranslatable('locales');
    }
};
