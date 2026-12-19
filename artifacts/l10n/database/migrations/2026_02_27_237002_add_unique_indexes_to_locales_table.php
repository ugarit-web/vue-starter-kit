<?php

declare(strict_types=1);

use Heritage\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The partial indexes now live on the create migrations, and existing databases
     * are brought forward by 2026_10_19_160000_refine_i18n_constraints.
     */
    public function up(): void
    {
        //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
