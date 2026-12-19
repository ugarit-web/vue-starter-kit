<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;
use Heritage\Database\Schema\Blueprint;
use Heritage\Support\Facades\DB;
use Heritage\Support\Facades\Schema;

/**
 * Partial unique indexes that ignore soft-deleted rows, one live default locale,
 * and a country link that restrict-deletes. Safe after the original create migrations,
 * and a no-op when those migrations already created this schema.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->dropIndexIfPresent('locales', 'locales_language_country_not_null');
        $this->dropIndexIfPresent('locales', 'locales_language_country_null');

        $this->ensurePartial('languages', ['code']);
        $this->ensurePartial('locales', ['language_id', 'country_id'], ['country_id' => 'not null']);
        $this->ensurePartial('locales', ['language_id'], ['country_id' => 'null']);
        $this->ensurePartial('locales', ['default'], ['default' => 'true']);

        if (Schema::hasTable('languages') && ! Schema::hasColumn('languages', 'font')) {
            Schema::table('languages', function (Blueprint $table) {
                $table->string('font', 100)->nullable()->after('native_name');
            });
        }

        $this->restrictCountryDelete();
        $this->constrainLanguageTranslationLocale();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // A restrict foreign key and partial indexes cannot be folded back safely.
    }

    /**
     * @param  array<int, string>  $columns
     * @param  array<string, 'null'|'not null'|'true'|'false'>  $and
     */
    protected function ensurePartial(string $table, array $columns, array $and = []): void
    {
        if (! Schema::hasTable($table) || ! Schema::getConnection()->getSchemaBuilder()->supportsPartialIndexes()) {
            return;
        }

        $index = $table.'_'.implode('_', $columns).'_unique';
        $definition = str_replace(['"', '`', '[', ']'], '', strtolower((string) $this->indexDefinition($index)));

        if ($definition !== '' && str_contains($definition, 'deleted_at') && $this->predicatesMatch($definition, $and)) {
            return;
        }

        if (Schema::hasIndex($table, $index)) {
            Schema::table($table, function (Blueprint $blueprint) use ($index) {
                $blueprint->dropUnique($index);
            });
        }

        Schema::partialUnique($table, $columns, $and);
    }

    /**
     * @param  array<string, 'null'|'not null'|'true'|'false'>  $and
     */
    protected function predicatesMatch(string $definition, array $and): bool
    {
        foreach ($and as $column => $predicate) {
            $column = strtolower($column);
            $matches = match ($predicate) {
                'null' => str_contains($definition, $column.' is null'),
                'not null' => str_contains($definition, $column.' is not null'),
                'true' => str_contains($definition, $column.' is true') || str_contains($definition, $column.' = 1'),
                'false' => str_contains($definition, $column.' is false') || str_contains($definition, $column.' = 0'),
                default => false,
            };

            if (! $matches) {
                return false;
            }
        }

        return true;
    }

    protected function dropIndexIfPresent(string $table, string $index): void
    {
        if (Schema::hasTable($table) && Schema::hasIndex($table, $index)) {
            Schema::table($table, function (Blueprint $blueprint) use ($index) {
                $blueprint->dropIndex($index);
            });
        }
    }

    /**
     * Replace ON DELETE SET NULL with RESTRICT so deleting a country cannot collapse ar-EG into ar.
     */
    protected function restrictCountryDelete(): void
    {
        if (! Schema::hasTable('locales')) {
            return;
        }

        foreach (Schema::getForeignKeys('locales') as $foreign) {
            if (($foreign['columns'] ?? null) !== ['country_id']) {
                continue;
            }

            if (str_contains(strtolower((string) ($foreign['on_delete'] ?? '')), 'set null')) {
                Schema::table('locales', function (Blueprint $table) {
                    $table->dropForeign(['country_id']);
                    $table->foreign('country_id')->references('id')->on('countries')->restrictOnDelete();
                });
            }

            return;
        }
    }

    /**
     * language_translations.locale_id is created before the locales table exists.
     */
    protected function constrainLanguageTranslationLocale(): void
    {
        if (! Schema::hasTable('language_translations') || ! Schema::hasTable('locales')) {
            return;
        }

        if (! Schema::hasColumn('language_translations', 'locale_id')) {
            return;
        }

        if (Schema::hasForeignKey('language_translations', ['locale_id'])) {
            return;
        }

        Schema::table('language_translations', function (Blueprint $table) {
            $table->foreign('locale_id')->references('id')->on('locales')->cascadeOnDelete();
        });
    }

    protected function indexDefinition(string $index): ?string
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            $sql = DB::scalar('select sql from sqlite_master where type = ? and name = ?', ['index', $index]);

            return $sql === null ? null : (string) $sql;
        }

        if ($driver === 'pgsql') {
            $sql = DB::scalar('select indexdef from pg_indexes where indexname = ?', [$index]);

            return $sql === null ? null : (string) $sql;
        }

        return null;
    }
};
