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
        Schema::createTranslatable('languages', function (Blueprint $table) {
            // Primary unique identifier
            $table->id();

            // ISO 639-1 code (e.g. "ar", "en"). Unique among live rows, added below.
            $table->string('code', 10);

            // Name of the language in itself (e.g. "العربية")
            $table->string('native_name', 100);

            // Optional UI font family. Direction stays on ltr.
            $table->string('font', 100)->nullable();

            // Name (text, translated). varchar(255), matching the HTTP max.
            $table->string('name')->translatable();

            // Left-to-right script (false for Arabic, Hebrew, ...)
            $table->boolean('ltr')->default(true);

            // Active (true/false flag)
            $table->boolean('active')->default(true);

            // Soft deletion timestamp for auditing and data safety
            $table->softDeletes();

            // Record creation and update timestamps
            $table->timestamps();
        }, [
            // locales does not exist yet; the next migration adds the foreign key.
            'locale_column' => 'locale_id',
            'locale_table' => null,
        ]);

        Schema::partialUnique('languages', ['code']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExistsTranslatable('languages');
    }
};
